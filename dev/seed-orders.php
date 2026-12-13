<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
	fwrite(STDERR, "This fixture script must be run from the command line.\n");
	exit(1);
}

$htdocs = $argv[1] ?? '';
$adminLogin = $argv[2] ?? 'admin';

if ($htdocs === '' || !is_file($htdocs.'/main.inc.php') || !in_array($argv[3] ?? '', ['', '--configure'], true)) {
	fwrite(STDERR, "Usage: php dev/seed-orders.php /path/to/dolibarr/htdocs [admin-login] [--configure]\n");
	exit(1);
}

// Refuse stale config before bootstrapping an application with write access.
$markerFile = dirname($htdocs).'/.formic-test-id';
$fixtureToken = is_file($markerFile) ? trim(file_get_contents($markerFile)) : '';
if (!preg_match('/^[a-f0-9]{48}$/D', $fixtureToken)) {
	failFixture('Missing test database identity. Use a fresh isolated installation.');
}
require $htdocs.'/conf/conf.php';
$expectedTarget = [
	'host' => getenv('FORMIC_DB_HOST') ?: '127.0.0.1',
	'port' => getenv('FORMIC_DB_PORT') ?: '3306',
	'name' => getenv('FORMIC_DB_NAME') ?: 'formic_dolibarr_test',
	'user' => getenv('FORMIC_DB_USER') ?: 'formic_test',
	'prefix' => 'llx_',
];
foreach ($expectedTarget as $field => $expected) {
	$actual = (string) (${'dolibarr_main_db_'.$field} ?? '');
	if ($actual !== $expected) {
		failFixture("Database {$field} mismatch: expected {$expected}, configured {$actual}. No fixtures written.");
	}
}

// Check the marker before Dolibarr bootstrap can initialize any modules.
function matchesFixtureTarget(?object $identity, array $expected, string $token): bool
{
	return $identity && $identity->dbname === $expected['name'] && (string) $identity->dbport === $expected['port']
		&& hash_equals($token, $identity->id);
}

$identityQuery = 'SELECT DATABASE() AS dbname, @@port AS dbport, id FROM formic_test_identity';
try {
	$connection = new mysqli($expectedTarget['host'], $expectedTarget['user'], $dolibarr_main_db_pass,
		$expectedTarget['name'], (int) $expectedTarget['port']);
	$identity = $connection->query($identityQuery);
	if (!$identity || $identity->num_rows !== 1 || !matchesFixtureTarget($identity->fetch_object(), $expectedTarget, $fixtureToken)) {
		failFixture('Unexpected database, port or test identity. No fixtures written.');
	}
	$connection->close();
} catch (mysqli_sql_exception $exception) {
	failFixture('Cannot verify the configured test database identity. No fixtures written.');
}

define('NOLOGIN', 1);
define('NOREQUIREMENU', 1);
define('NOREQUIREHTML', 1);
define('NOREQUIREAJAX', 1);
define('NOTOKENRENEWAL', 1);

$_SERVER['SERVER_NAME'] = '127.0.0.1';
$_SERVER['SERVER_PORT'] = '18090';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['SCRIPT_NAME'] = '/dev/seed-orders.php';

require $htdocs.'/main.inc.php';
require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';
require_once DOL_DOCUMENT_ROOT.'/societe/class/societe.class.php';
require_once DOL_DOCUMENT_ROOT.'/product/class/product.class.php';
require_once DOL_DOCUMENT_ROOT.'/commande/class/commande.class.php';
require_once DOL_DOCUMENT_ROOT.'/expedition/class/expedition.class.php';
require_once DOL_DOCUMENT_ROOT.'/user/class/user.class.php';

/** @var DoliDB $db */
/** @var Conf $conf */
global $db, $conf, $user;

function failFixture(string $message, ?CommonObject $object = null): never
{
	if ($object !== null) {
		$details = trim($object->error.' '.implode(' ', $object->errors));
		if ($details !== '') {
			$message .= ': '.$details;
		}
	}
	global $db;
	if (isset($db) && $db->transaction_opened > 0) {
		$db->rollback();
	}
	fwrite(STDERR, $message."\n");
	exit(1);
}

function setFixtureConstant(DoliDB $db, Conf $conf, string $name, string $value): void
{
	$result = dolibarr_set_const($db, $name, $value, 'chaine', 0, '', $conf->entity);
	if ($result < 0) {
		failFixture("Unable to set Dolibarr constant {$name}");
	}
	$conf->global->{$name} = $value;
}

function findRowId(DoliDB $db, string $table, string $where, string $idColumn = 'rowid'): int
{
	$result = $db->query('SELECT '.$idColumn.' AS fixture_id FROM '.MAIN_DB_PREFIX.$table.' WHERE '.$where.' LIMIT 2');
	if (!$result) {
		failFixture('Database lookup failed: '.$db->lasterror());
	}
	if ($db->num_rows($result) > 1) {
		failFixture("Ambiguous {$table} fixture lookup.");
	}
	$row = $db->fetch_object($result);
	return $row ? (int) $row->fixture_id : 0;
}

$check = $db->query($identityQuery);
if ((int) $conf->entity !== 1 || !$check || $db->num_rows($check) !== 1
	|| !matchesFixtureTarget($db->fetch_object($check), $expectedTarget, $fixtureToken)) {
	failFixture('Unexpected database, port, entity or test identity. No fixtures written.');
}

$admin = new User($db);
if ($admin->fetch(0, $adminLogin) <= 0 || !$admin->admin || !in_array((int) $admin->entity, [0, 1], true)) {
	failFixture("Admin user '{$adminLogin}' was not found");
}
$user = $admin;

$countryId = findRowId($db, 'c_country', "code = 'CN'");
if (($argv[3] ?? '') === '--configure') {
	setFixtureConstant($db, $conf, 'MAIN_INFO_SOCIETE_NOM', 'Formic Theme Lab');
	setFixtureConstant($db, $conf, 'MAIN_INFO_SOCIETE_COUNTRY', (string) $countryId);
	setFixtureConstant($db, $conf, 'MAIN_INFO_SOCIETE_TOWN', 'Shanghai');
	setFixtureConstant($db, $conf, 'MAIN_MONNAIE', 'CNY');
	setFixtureConstant($db, $conf, 'MAIN_LANG_DEFAULT', 'zh_CN');
	setFixtureConstant($db, $conf, 'MAIN_THEME', 'formic');
	setFixtureConstant($db, $conf, 'MAIN_FORCETHEME', 'formic');
	setFixtureConstant($db, $conf, 'ALLOW_THEME_JS', '1');
	setFixtureConstant($db, $conf, 'THEME_DARKMODEENABLED', '0');

	foreach (['modSociete', 'modProduct', 'modService', 'modCommande', 'modExpedition', 'modFacture'] as $moduleName) {
		$result = activateModule($moduleName, 1);
		if (!empty($result['errors'])) {
			failFixture("Unable to activate {$moduleName}: ".implode('; ', $result['errors']));
		}
	}
	exit(0);
}

if (!isModEnabled('societe') || !isModEnabled('product') || !isModEnabled('service') || !isModEnabled('invoice')
	|| !isModEnabled('order') || !isModEnabled('shipping') || empty($conf->commande->multidir_output[1])) {
	failFixture('Missing modules or output directory. Re-run setup with FORMIC_RESET_SETTINGS=1.');
}
$admin->loadRights('', 1);
$user = $admin;

$thirdPartyId = findRowId($db, 'societe', "entity = 1 AND ref_ext = 'FORMIC-DEMO-CUSTOMER'");
if ($thirdPartyId === 0) {
	$thirdParty = new Societe($db);
	$thirdParty->name = '蚁巢科技（上海）有限公司';
	$thirdParty->ref_ext = 'FORMIC-DEMO-CUSTOMER';
	$thirdParty->client = 1;
	$thirdParty->code_client = 'auto';
	$thirdParty->status = 1;
	$thirdParty->address = '浦东新区世纪大道 100 号';
	$thirdParty->zip = '200120';
	$thirdParty->town = '上海';
	$thirdParty->country_id = $countryId;
	$thirdParty->country_code = 'CN';
	$thirdParty->email = 'orders@example.test';
	$thirdPartyId = $thirdParty->create($admin);
	if ($thirdPartyId <= 0) {
		failFixture('Unable to create demo customer', $thirdParty);
	}
}

function fixtureProduct(DoliDB $db, User $admin, string $ref, string $label, int $type): int
{
	$id = findRowId($db, 'product', "entity = 1 AND ref = '".$db->escape($ref)."'");
	$product = new Product($db);
	if ($id) {
		if ($product->fetch($id) <= 0 || $product->ref_ext !== $ref || (int) $product->type !== $type) {
			failFixture("Unexpected product for {$ref}. Refusing to reuse it.");
		}
		return $id;
	}
	$product->ref = $ref;
	$product->ref_ext = $ref;
	$product->label = $label;
	$product->type = $type;
	$product->status = 1;
	$product->status_buy = 0;
	$product->price = 1280;
	$product->price_ttc = 1446.40;
	$product->price_base_type = 'HT';
	$product->tva_tx = 13;
	$id = $product->create($admin);
	if ($id <= 0) {
		failFixture("Unable to create {$ref}", $product);
	}
	return $id;
}

$serviceId = fixtureProduct($db, $admin, 'FORMIC-SUPPORT', 'Formic 主题实施与支持', Product::TYPE_SERVICE);
$goodsId = fixtureProduct($db, $admin, 'FORMIC-KIT', 'Formic 样品套装', Product::TYPE_PRODUCT);

$paymentTermId = findRowId($db, 'c_payment_term', "code = '30D' AND active = 1");
$paymentModeId = findRowId($db, 'c_paiement', "code = 'VIR' AND active = 1", 'id');

$fixtures = array(
	array('key' => 'FORMIC-DRAFT', 'label' => '草稿订单', 'status' => Commande::STATUS_DRAFT, 'qty' => 1, 'price' => 1280.00, 'days_ago' => 0),
	array('key' => 'FORMIC-VALIDATED', 'label' => '已确认订单', 'status' => Commande::STATUS_VALIDATED, 'qty' => 2, 'price' => 1680.00, 'days_ago' => 2),
	array('key' => 'FORMIC-PROCESSING', 'label' => '处理中订单', 'status' => Commande::STATUS_SHIPMENTONPROCESS, 'qty' => 3, 'price' => 1980.00, 'days_ago' => 5),
	array('key' => 'FORMIC-CLOSED', 'label' => '已完成订单', 'status' => Commande::STATUS_CLOSED, 'qty' => 5, 'price' => 2280.00, 'days_ago' => 12),
	array('key' => 'FORMIC-CANCELED', 'label' => '已取消订单', 'status' => Commande::STATUS_CANCELED, 'qty' => 1, 'price' => 980.00, 'days_ago' => 20),
);

function verifyOrder(DoliDB $db, int $customer, int $product, array $fixture): int
{
	$key = $db->escape($fixture['key']);
	$sql = 'SELECT c.rowid, c.ref_client, c.ref_ext, c.fk_statut, c.total_ht, c.total_tva, c.total_ttc,'
		.' d.rowid AS line_id, d.qty, d.fk_product, d.product_type, p.fk_product_type, d.subprice, d.tva_tx'
		.' FROM '.MAIN_DB_PREFIX.'commande c LEFT JOIN '.MAIN_DB_PREFIX.'commandedet d ON d.fk_commande=c.rowid'
		.' LEFT JOIN '.MAIN_DB_PREFIX.'product p ON p.rowid=d.fk_product'
		." WHERE c.entity=1 AND c.fk_soc={$customer} AND (c.ref_client='{$key}' OR c.ref_ext='{$key}')";
	$res = $db->query($sql);
	if (!$res) {
		failFixture($db->lasterror());
	}
	$row = $db->fetch_object($res);
	if (!$row) {
		return 0;
	}
	$total = $fixture['qty'] * $fixture['price'];
	if ($db->num_rows($res) !== 1 || $row->ref_client !== $key || $row->ref_ext !== $key || (int) $row->fk_statut !== $fixture['status']
		|| $row->product_type !== $row->fk_product_type || (int) $row->fk_product !== $product || (float) $row->qty != $fixture['qty']
		|| (float) $row->tva_tx != 13 || (float) $row->subprice != $fixture['price']
		|| (float) $row->total_ht != $total || (float) $row->total_tva != round($total * 0.13, 2)
		|| (float) $row->total_ttc != round($total * 1.13, 2)) {
		failFixture("Incomplete or conflicting fixture {$key}. Check customer, status, lines and totals.");
	}
	if ($fixture['status'] === Commande::STATUS_SHIPMENTONPROCESS) {
		$sql = 'SELECT e.fk_statut, ed.qty FROM '.MAIN_DB_PREFIX.'expeditiondet ed'
			.' JOIN '.MAIN_DB_PREFIX.'expedition e ON e.rowid=ed.fk_expedition'
			.' JOIN '.MAIN_DB_PREFIX."element_element l ON l.fk_target=e.rowid AND l.targettype='shipping'"
			." WHERE e.entity=1 AND e.fk_soc={$customer} AND ed.fk_elementdet=".(int) $row->line_id
			." AND l.sourcetype='commande' AND l.fk_source=".(int) $row->rowid;
		$res = $db->query($sql);
		if (!$res || $db->num_rows($res) !== 1 || !($shipment = $db->fetch_object($res))
			|| (int) $shipment->fk_statut !== 1 || (float) $shipment->qty != 1) {
			failFixture("Expected one validated partial shipment for {$key}.");
		}
	}
	return (int) $row->rowid;
}

$created = 0;
$verified = 0;
foreach ($fixtures as $fixture) {
	$isGoods = in_array($fixture['status'], [Commande::STATUS_VALIDATED, Commande::STATUS_SHIPMENTONPROCESS], true);
	$productId = $isGoods ? $goodsId : $serviceId;
	if (!$db->begin()) {
		failFixture('Cannot start fixture transaction');
	}
	if (verifyOrder($db, $thirdPartyId, $productId, $fixture)) {
		if (!$db->commit()) {
			failFixture('Cannot finish fixture verification');
		}
		$verified++;
		continue;
	}

	$order = new Commande($db);
	$order->socid = $thirdPartyId;
	$order->date = dol_now() - ((int) $fixture['days_ago'] * 86400);
	$order->date_commande = $order->date;
	$order->delivery_date = $order->date + (7 * 86400);
	$order->source = 0;
	$order->ref_ext = $fixture['key'];
	$order->ref_client = $fixture['key'];
	$order->note_public = $fixture['label'].'——Formic 主题状态测试数据';
	$order->cond_reglement_id = $paymentTermId;
	$order->mode_reglement_id = $paymentModeId;

	$orderId = $order->create($admin, 1);
	if ($orderId <= 0) {
		failFixture('Unable to create '.$fixture['label'], $order);
	}

	$lineResult = $order->addline(
		$isGoods ? 'Formic 样品套装' : 'Formic 主题实施与支持',
		(float) $fixture['price'],
		(float) $fixture['qty'],
		13,
		0,
		0,
		$productId
	);
	if ($lineResult <= 0) {
		failFixture('Unable to add an order line to '.$fixture['label'], $order);
	}

	if ($fixture['status'] !== Commande::STATUS_DRAFT) {
		if ($order->fetch($orderId) <= 0 || $order->valid($admin, 0, 1) <= 0) {
			failFixture('Unable to validate '.$fixture['label'], $order);
		}
	}

	if ($fixture['status'] === Commande::STATUS_SHIPMENTONPROCESS) {
		$shipment = new Expedition($db);
		$shipment->socid = $thirdPartyId;
		$shipment->origin = $shipment->origin_type = 'commande';
		$shipment->origin_id = $orderId;
		if ($shipment->addline(0, $lineResult, 1) <= 0 || $shipment->create($admin) <= 0
			|| $shipment->valid($admin) <= 0) {
			failFixture('Cannot validate partial shipment', $shipment);
		}
	} elseif ($fixture['status'] === Commande::STATUS_CLOSED) {
		if ($order->cloture($admin, 1) < 0) {
			failFixture('Unable to close '.$fixture['label'], $order);
		}
	} elseif ($fixture['status'] === Commande::STATUS_CANCELED) {
		if ($order->cancel($admin) < 0) {
			failFixture('Unable to cancel '.$fixture['label'], $order);
		}
	}

	if (verifyOrder($db, $thirdPartyId, $productId, $fixture) !== $orderId || !$db->commit()) {
		failFixture('Cannot verify or commit '.$fixture['key']);
	}
	$created++;
	$verified++;
}

echo "Demo customer: {$thirdPartyId}\n";
echo "Demo service: {$serviceId}; goods: {$goodsId}\n";
echo "Orders created: {$created}; verified: {$verified}\n";
