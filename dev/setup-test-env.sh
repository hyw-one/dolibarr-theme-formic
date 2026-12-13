#!/usr/bin/env bash

set -euo pipefail

repo_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
runtime_dir="${repo_root}/.test-env"
dolibarr_version="${DOLIBARR_VERSION:-23.0.0}"
dolibarr_dir="${runtime_dir}/dolibarr-${dolibarr_version}"
htdocs_dir="${dolibarr_dir}/htdocs"
documents_dir="${runtime_dir}/dolibarr-documents"
archive_path="${runtime_dir}/dolibarr-${dolibarr_version}.tar.gz"
download_url="https://github.com/Dolibarr/dolibarr/archive/refs/tags/${dolibarr_version}.tar.gz"

db_name="${FORMIC_DB_NAME:-formic_dolibarr_test}"
db_user="${FORMIC_DB_USER:-formic_test}"
db_password="${FORMIC_DB_PASSWORD:-formic_test}"
db_host="${FORMIC_DB_HOST:-127.0.0.1}"
db_port="${FORMIC_DB_PORT:-3306}"
db_root_user="${FORMIC_DB_ROOT_USER:-root}"
db_root_password="${FORMIC_DB_ROOT_PASSWORD:-}"
test_url="${FORMIC_TEST_URL:-http://127.0.0.1:18090}"
admin_login="${FORMIC_ADMIN_LOGIN:-admin}"
admin_password="${FORMIC_ADMIN_PASSWORD:-admin}"

umask 077
if [[ ! "$db_name" =~ ^[a-zA-Z0-9_]+$ || ! "$db_user" =~ ^[a-zA-Z0-9_]+$ || ! "$db_port" =~ ^[0-9]+$ ]]; then
	echo "Invalid test database identifier or port." >&2
	exit 1
fi
if [[ "$db_host" == localhost ]]; then
	echo "Use 127.0.0.1 so both clients use the requested TCP port." >&2
	exit 1
fi

mysql_root() {
	MYSQL_PWD="$db_root_password" mysql --protocol=TCP -h "$db_host" -P "$db_port" -u "$db_root_user" "$@"
}

mysql_app() {
	MYSQL_PWD="$db_password" mysql --protocol=TCP -h "$db_host" -P "$db_port" -u "$db_user" "$db_name" "$@"
}

mkdir -p "${runtime_dir}" "${documents_dir}"

if [[ ! -d "${htdocs_dir}" ]]; then
	if [[ ! -f "${archive_path}" ]]; then
		echo "Downloading Dolibarr ${dolibarr_version}..."
		curl -fL --retry 3 -o "${archive_path}" "${download_url}"
	fi
	echo "Extracting Dolibarr ${dolibarr_version}..."
	tar -xzf "${archive_path}" -C "${runtime_dir}"
fi

conf_file="${htdocs_dir}/conf/conf.php"
marker="${dolibarr_dir}/.formic-test-id"
configure="${FORMIC_RESET_SETTINGS:-0}"
if [[ ! -s "${conf_file}" ]]; then
	table_count="$(mysql_root -NBe "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='$db_name'")"
	if [[ -e "$marker" || "$table_count" != 0 ]]; then
		echo "Refusing to install over an existing database or incomplete test environment." >&2
		exit 1
	fi
	password_sql="$(printf '%s' "$db_password" | sed "s/'/''/g")"
	# Database-level GRANT treats underscores as single-character wildcards.
	grant_name="$(printf '%s' "$db_name" | sed 's/_/\\_/g')"
	mysql_root <<SQL
SET SESSION sql_mode='NO_BACKSLASH_ESCAPES';
CREATE DATABASE IF NOT EXISTS \`$db_name\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$db_user'@'localhost' IDENTIFIED BY '$password_sql';
CREATE USER IF NOT EXISTS '$db_user'@'127.0.0.1' IDENTIFIED BY '$password_sql';
GRANT ALL PRIVILEGES ON \`$grant_name\`.* TO '$db_user'@'localhost';
GRANT ALL PRIVILEGES ON \`$grant_name\`.* TO '$db_user'@'127.0.0.1';
SQL
	mysql_app -e 'SELECT 1' >/dev/null
	touch "${conf_file}"

	# Dolibarr 23.0.0 creates an unbounded index on a TEXT column. MySQL 9
	# rejects it, so patch only the downloaded test copy before installation.
	blockedlog_key_file="${htdocs_dir}/install/mysql/tables/llx_blockedlog.key.sql"
	perl -0pi -e 's/idx_linktoref \(linktoref\)/idx_linktoref (linktoref(255))/' "${blockedlog_key_file}"

	echo "Installing Dolibarr ${dolibarr_version}..."
	(
		cd "${htdocs_dir}/install"
		php step1.php set en_US "${htdocs_dir}" "${documents_dir}" "${test_url}" \
			"" "" mysqli "${db_host}" "${db_name}" "${db_user}" "${db_password}" \
			"${db_port}" llx_ "" "" > "${dolibarr_dir}/install-step1.html"
		php step2.php set en_US > "${dolibarr_dir}/install-step2.html"
		php step5.php "" "" en_US set "${admin_login}" "${admin_password}" \
			"${admin_password}" 1 > "${dolibarr_dir}/install-step5.html"
	)
	test -s "$conf_file"
	test "$(mysql_app -NBe "SELECT COUNT(*) FROM llx_user WHERE admin=1 AND entity IN (0,1)")" -gt 0
	test_id="$(php -r 'echo bin2hex(random_bytes(24));')"
	mysql_app -e "CREATE TABLE formic_test_identity (id char(48) PRIMARY KEY); INSERT INTO formic_test_identity VALUES ('$test_id')"
	printf '%s\n' "$test_id" > "$marker"
	configure=1
fi

if [[ "$configure" == 1 ]]; then
	php "${repo_root}/dev/seed-orders.php" "${htdocs_dir}" "${admin_login}" --configure
fi
# Reload module output directories and permissions after activation.
php "${repo_root}/dev/seed-orders.php" "${htdocs_dir}" "${admin_login}"
"${repo_root}/dev/sync-test-theme.sh"
echo "Dolibarr test environment is ready."
echo "URL:      ${test_url}"
echo "Login:    ${admin_login}"
echo "Start:    ./dev/start-test-env.sh"
