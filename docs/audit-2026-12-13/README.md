# Formic 业务逻辑与界面设计审计

2026-12-13 · `main` · `dc0c83b` · Dolibarr 23.0.0 · 简体中文

本文记录修复前的情况，源码链接指向审计时的版本。后续结果见[修复验证记录](verification/README.md)。

**建议在修复 4 项 P1 后再扩大部署。** 五笔示例订单的金额、状态与数据库一致，但使用者可能看不清金额、漏看图表中的草稿，或在编辑器里误以为表格内容为空。另有 9 项 P2 和 3 项 P3。优先级根据影响与复现场景评定，不代表已发生业务损失。

| 优先级 | 处置建议 | 涉及问题 |
| --- | --- | --- |
| P1 | 发布前修复并回归 | 01 自定义背景、02 状态与按钮对比度、03 草稿图表、04 富文本内容 |
| P2 | 下个迭代修复，涉及测试库选错的情况应在下次运行脚本前处理 | 05 负余额、06 复制反馈、07 批选、08 操作层级、09 导航、10 窄屏、11–13 测试数据与环境 |
| P3 | 纳入维护计划 | 14 重绘、15 自动化回归、16 文档与依赖 |

**范围。** 仓库交付主题包和开发脚本。对比了同版本 Eldy，检查了 PHP 样式生成、颜色配置、组件样式、菜单、图标、JS、编辑器、清单、安装和样例生成路径。生产主题未见直接修改订单状态或重算金额的代码。开发脚本会写库。报告中宿主文件路径均相对于 Dolibarr 的 `htdocs/`，用于解释接口与状态含义。

**验证环境。** 在临时目录中用本地 23.0.0 发行包、PHP 8.5.13、独立 MariaDB 13.1.2 和无头 Chromium 验证。MySQL 8.4 在本机初始化崩溃，未验证该引擎。使用测试管理员、`ALLOW_THEME_JS=1`，未接入现有业务数据库。截图均为示例数据。下文标明真实页面、组件复现和静态推断，建议的修复均未应用。

## 一、业务数据核对

从订单头、明细及商品关联读取数据，按客户参考号对照[浅色列表](orders0.png)和[深色列表](orders2.png)。列表默认金额列为未税金额。税额和含税金额由数据库与样例数量、单价和 13% 税率交叉核对。

| 参考号后缀 | 数据库状态 | 列表文案 | 数量 × 单价 | 未税金额 | 税额 | 含税金额 |
| --- | ---: | --- | ---: | ---: | ---: | ---: |
| DRAFT | 0 | 草稿 | 1 × 1,280 | 1,280.00 | 166.40 | 1,446.40 |
| VALIDATED | 1 | 已验证 | 2 × 1,680 | 3,360.00 | 436.80 | 3,796.80 |
| PROCESSING | 2 | 处理中 | 3 × 1,980 | 5,940.00 | 772.20 | 6,712.20 |
| CLOSED | 3 | 已交货 | 5 × 2,280 | 11,400.00 | 1,482.00 | 12,882.00 |
| CANCELED | -1 | 已取消 | 1 × 980 | 980.00 | 127.40 | 1,107.40 |
| 全部五行 | | | | **22,960.00** | **2,984.80** | **25,944.80** |

这里的合计包含草稿与已取消订单，只能用来验证当前筛选结果。不能用它推算销售收入、回款或实际发货量。宿主 `commande/class/commande.class.php:3758–3800` 将订单状态映射到不同的徽章类型。比如“处理中”使用 `badge-status4`，“已交货”使用 `badge-status6`，不能把徽章编号直接当作订单状态码。

## 二、发布前应处理的问题

### 01 · P1 · 浅色配置会使深色订单金额和日期几乎不可见

**真实页面。** 仅将 `THEME_ELDY_BACKBODY` 设为 `250,250,250`，强制深色后访问 `/commande/list.php`。五行背景均为 `#fafafa`，普通文字为 `#e6e6e6`，对比度 **1.20∶1**。单独配置 `THEME_ELDY_LINEIMPAIR1` 也会让隔行受影响。对照[默认深色](orders2.png)和[自定义背景](THEME_ELDY_BACKBODY.png)。

[配置识别](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/style.css.php#L248)把非空配置视为已定制。[深色调色板](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/formic_settings.inc.php#L266)沿用浅色工作区、菜单或行背景，却独立指定浅色文字。建议只让明确的深色配置覆盖深色默认值，对管理员配置按前景与背景成对验证。验收要覆盖默认、只设背景、只设奇偶行、只设菜单和自定义品牌色，在模式 1、2 检查日期、金额、菜单、选中行。

### 02 · P1 · 默认浅色的五种订单状态均难以辨认

**真实页面。** 以下为 Chromium 的最终前景与背景色，按 [W3C WCAG 2.2 普通文字对比度](https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html) 4.5∶1 评估。只检查可用控件和信息文字。草稿透明底按白色计算，即使用这一较有利的背景也未达标。

| 元素 | 文字 | 背景 | 对比度 |
| --- | --- | --- | ---: |
| 已验证 | #ffffff | #faad14 | 1.90∶1 |
| 处理中 | #ffffff | #52c41a | 2.27∶1 |
| 已取消 | #999999 | #f5f5f5 | 2.61∶1 |
| 草稿 | #999999 | #ffffff | 2.85∶1 |
| 已交货 | #777777 | #d9d9d9 | 3.17∶1 |
| 取消订单、删除 | #ffffff | #ff4d4f | 3.27∶1 |
| 普通主操作 | #ffffff | #1677ff | 4.10∶1 |

[基础色](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/theme_vars.inc.php#L89)和[徽章生成器](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/badges.inc.php#L288)共同决定文字颜色，[操作按钮](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/style.css.php#L6260)还直接指定白字。建议保留状态文字，黄绿底改深色字，灰色状态提高文字明度差，蓝红按钮加深底色并分别测试默认、悬停和键盘焦点。另需核对[纯圆点](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/style.css.php#L6533)场景，草稿、已交货和已取消会共享灰点，仅有圆点时应提供可获取的状态名称。

### 03 · P1 · 订单统计中的草稿扇区近乎消失，切回浅色也未恢复原边框

**真实页面。** 在 `/commande/index.php` 切换系统外观，五个数据点始终为 `[1,1,1,1,1]`。[深色截图](actualdark.png)右上方的空缺实际代表 **1 笔草稿，占 20%**。草稿填充一直透明，边框从 `#d9d9d9` 变成 `#1d1e20`，切回浅色后仍是后者。强制深色也可复现。数值与总计没有变化。

宿主 `core/lib/order.lib.php:297–334` 以负号前缀标记空心草稿，`core/class/dolgraph.class.php:1341–1393` 生成弧段颜色数组。Formic [尝试补色](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/formic.js#L53)，随后[统一改写边框](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/formic.js#L410)。Chart.js 3.7.1 的最终渲染值证明补色和[恢复](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/formic.js#L276)均未达到预期。且草稿原边框与已交货填充同为 `#d9d9d9`，直接填实也会混淆二者。

建议保留空心语义，用高对比描边或纹理区分草稿，图例同步。按原始配置和数据集对象保存状态，避免将解析后的选项对象写回自身。验收应断言各扇区、图例和切回后的实际渲染值，覆盖单一草稿、混合状态及数据集更新。

### 04 · P1 · CKEditor 可把已有内容显示成近似空白

**组件复现。** 在随发行包提供的 CKEditor 中加载 Formic 配置，保留内联样式，放入白底黑字表格。单元格显示为 `#f5f5f7` 字配 `#ffffff` 底，对比度 **1.09∶1**。[实验截图下半部](ckdark.png)显示金额几乎不可见。读取 `getData()` 仍为黑字白底，风险在于编辑者误判内容为空并重复填写或删除。具体业务字段是否保留内联样式还取决于宿主的内容过滤配置。

**真实页面。** 在草稿订单卡片以模式 1 打开编辑器。浅色启动再切深色，iframe 仍是白底，深色启动再切浅色，仍是 `rgb(28,28,30)`。深色初始加载时同一 iframe 中有两个指向 `dark-contents.css` 的链接。

[内容样式](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/ckeditor/dark-contents.css#L52)强制指定单元格文字颜色，[配置](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/ckeditor/config.js#L47)和[初始化监听](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/ckeditor/config.js#L140)分别注入样式。建议只为未指定颜色的内容设置默认值，尊重作者定义的前景与背景，统一管理样式链接并在外观变化、编辑器销毁时清理。验收覆盖普通文本、带底色表格、链接、源码往返和多个实例，保存前后 HTML 语义须一致。

## 三、交互与设计风险

### 05 · P2 · 列表行样式覆盖负余额的错误色

**宿主标记复现。** 宿主 `compta/bank/bankentries_list.php:1483,1824,1840` 对负余额使用 `td.error.nowrap.right`。在已加载主题的页面用同结构的 `table.liste > tbody > tr.oddeven` 并排放置普通和错误单元格，两者在浅色均为 `#1f1f1f`，深色均为 `#e6e6e6`。错误格仍保留粗体和负号。没有在真实银行账簿上做交易测试。

[通用单元格规则](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/style.css.php#L5791)以 `color: inherit !important` 覆盖[错误色](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/global.inc.php#L5666)。建议让行只提供默认前景，保留单元格自己的错误、告警及自定义业务样式。增加普通、负数、悬停、选中四种组合的测试。

### 06 · P2 · 尚未复制客户代码就显示成功勾号

**真实页面。** 打开[合作方卡片](company0.png)，客户代码旁同时出现复制图标和绿勾。未点击时 `.clipboardCPTick.hidden` 已是 `inline-flex`，宽 24 px。宿主 `core/js/lib_foot.js.php:327–338` 只在复制成功时展示勾号，约两秒后隐藏。

[通用图标规则](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/style.css.php#L1382)优先级高于 [span.hidden](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/global.inc.php#L6324)。建议保留宿主对外层可见性的控制，只调整图标伪元素。验证初始无勾、成功短暂显示、失败无勾、超时隐藏。该问题与剪贴板内容是否实际写入是两件事。

### 07 · P2 · 批量勾选后横向核对缺少持续标识

**真实页面。** 勾选订单后移开鼠标，复选框仍被选中，批操作确认按钮出现，但第一行恢复为浅色 `#fcfcfd` 或深色 `#141414`。[桌面选中](select.png)和[手机左侧](phonechecked.png)仍能看到勾选框。[滚到金额和状态列](phoneright.png)后，编号和勾选框同时离开视口。此时单靠悬停底色难以确认目标行。未发现提交了错误的订单 ID。

[选中规则](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/style.css.php#L5850)依赖 `.selected`、`.rowselected` 等类，实际订单行保持 `.row-with-select`，变化发生在 `input.checkforselect:checked`。且[浅色默认值](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/theme_vars.inc.php#L64)将悬停和选中设成相同颜色。建议窄范围匹配真实勾选状态，采用独立底色和边线，在窄屏保留订单标识或已选数量。验收覆盖单选、全选、取消、区间选择、滚动和批操作确认前核对。

### 08 · P2 · 提交与取消使用同一主操作样式

**真实页面与设计判断。** [创建订单](savecancel.png)中“创建草稿”和“取消”都是 90 px 宽、白字蓝底 `#1677ff`。[发货页](ship.png)也有同样的操作层级。已验证订单卡片的发送邮件、变更、归类为已交货、分类计费、复制均为同级蓝色，取消订单和删除均为同级红色。点击删除可到达确认对话框，本次未确认删除。

[主按钮选择器](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/style.css.php#L6260)同时命中 `.button-save` 和 `.button-cancel`。建议先让取消使用有边框的中性样式，保留宿主顺序和焦点。对删除等不可逆操作保留危险提示，依照明确的动作类决定样式，避免根据翻译文案或第几个按钮推断业务含义。

### 09 · P2 · 顶部菜单模式 2 和 3 的悬停文字没有出现

**真实页面。** 分别设置 `THEME_TOPMENU_DISABLE_IMAGE=2` 和 `3`，1440 px 下悬停首页图标，等待 500 ms。父级已命中悬停，标题仍为 `display:none`、宽高均为 0。[模式 2 截图](nav2.png)。宿主 `core/lib/usergroups.lib.php:537–543` 的设计分别是显示全部文字和只显示当前文字。对照模式 1 文字可见，模式 4 只显示图标符合预期。

[隐藏规则](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/style.css.php#L9025)比[悬停恢复规则](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/style.css.php#L9060)更具体，还清零宽高。建议只在未悬停且没有键盘焦点时隐藏，恢复时同时还原尺寸，并验证模式 0–4、键盘切换、触屏和长标题。

### 10 · P2 · 窄屏产品列表工具栏撑宽页面

**真实页面。** 初始模块组合下，[390 px 产品列表](products0phone.png)的页面宽度为 415 px，标题逐字换行，右侧新建入口部分超出画面。320 px 下仍宽 415 px，合作方列表宽 335 px。增开模块后再次测量，390 px 产品页宽 410 px，标题表宽 401 px，而数据表滚动容器宽 371 px。订单页同宽下文档宽 390 px，数据表可以局部滚动。

[标题区](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/style.css.php#L5466)及[窄屏表单适配](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/style.css.php#L8491)未解决列表工具栏的最小宽度。建议让标题和操作在窄屏分行，限制 Select2 的最小宽度，并保持数据表内部滚动。按 [W3C 重排说明](https://www.w3.org/WAI/WCAG22/Understanding/reflow.html)区分确需二维展示的数据表与外围控件。验收时测量文档宽度并验证所有新建入口，不要用全页裁切掩盖溢出。

## 四、样例与环境的业务逻辑

### 11 · P2 · 样例能展示订单状态，但无法验证实物发货

**真实页面与数据库。** [初始化](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/dev/seed-orders.php#L89)只显式启用合作方、产品和订单，却[创建服务](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/dev/seed-orders.php#L119)。五行 `product_type` 均为 1。默认管理员可在列表看到商品，进入[服务详情被拒绝](service0.png)。在测试副本补开服务、发票和发货模块后，[服务卡片可访问](serviceon.png)，而[创建发货单](ship.png)的发货数量显示为 NA。

[处理中订单](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/dev/seed-orders.php#L192)直接写入 `fk_statut=2`，没有关联发货单。首次执行还出现 16 条 PHP Warning，来自宿主 `commande/class/commande.class.php:632–633` 访问未初始化的 `multidir_output`，脚本最后仍报告就绪。建议分两阶段启用模块和创建数据，重新加载配置，保留服务样例，另加实物商品及通过宿主接口建立的部分发货样例。验收时核对订单行、已发、剩余数量和关联单据，并要求首次安装无上述警告。

### 12 · P2 · 已存在的半成品订单会被误认为初始化成功

**正常重跑实测，异常路径静态推断。** 第一次创建 5 笔，第二次创建 0 笔。脚本[仅按客户参考号判重](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/dev/seed-orders.php#L149)，先建单再加行、验证和变更状态，缺少覆盖整笔样例的事务。若建单后中断，重跑会跳过同号记录，最后的 `total fixtures` 来自定义数组长度。客户、商品和订单查找也未显式限定当前实体。

建议按实体、示例客户和稳定标识核验，单笔事务内完成创建和状态变更，检查 `fetch` 结果，结束时回读数量、税额和状态。验收应模拟加行失败、同号不同客户、错误状态、跨实体同名商品，确保不覆盖非样例数据且失败可见。

### 13 · P2 · 配置变更后，安装脚本可能写入非预期的旧测试库

**静态推断，仅影响开发工具。** [管理连接](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/dev/setup-test-env.sh#L32)未使用应用连接的主机和端口，数据库已存在时会跳过建用户和授权。[非空 conf.php](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/dev/setup-test-env.sh#L71)会跳过重新安装，但仍调用 seed，后者从原配置连接数据库并[重设公司、币种、语言及主题](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/dev/seed-orders.php#L79)。更换 `FORMIC_DB_NAME` 不能保证切换到新库。没有对用户原有库做切换实验。

建议写入前核对实际连接的服务器、端口、库名、实体与专用测试标识，发现不一致就退出并显示目标差异，管理连接和应用连接显式使用同一目标。把重置设置与补齐订单拆开，避免输出明文凭据。验收使用两个空白测试库，确认切换配置时旧库不发生写入。

## 五、技术设计与长期维护

### 14 · P3 · 无关 DOM 更新会重绘图表

在深色订单统计页，每隔 50 ms 在页面末尾追加一个空白文本节点，10 次引起 10 次 `chart.update` 调用。该实验反映刷新频率，未测得用户可感知的延迟。[全页观察器](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/formic.js#L599)只判断页面是否已有 canvas 或 ACE，[刷新入口](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/formic.js#L460)又遍历全部图表。[构造器代理](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/formic.js#L372)也在浅色安装，默认文字颜色写入全局。建议仅处理新挂载的目标节点、模式变化与已变化的实例，优先使用 Chart.js 插件接口。验收要求无关节点变化不触发图表更新，其他图表的原有配置保持不变。

### 15 · P3 · 主题回归缺少自动化检查

[现有工作流](../../.github/workflows/commit-messages.yml)检查提交信息。主样式 9,313 行，2,736 行包含 `!important`。实测浅色和强制深色 CSS 正文分别为 547,683 和 647,077 字节，未计网络压缩。多处冲突已在 05、06、09 复现。建议先加入文末的页面断言，再按颜色、布局、组件和状态拆分覆盖层，控制选择器优先级。保留既有 PHP 入口和无构建部署方式。

### 16 · P3 · 文档低估了布局改动与运行依赖

[README](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/README.md#L317)将 JS 描述为仅调色，实际还会[滚动顶部菜单](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/formic.js#L559)。CSS 在 [1180 px](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/style.css.php#L8675)切换侧栏表现，在 [767 px 以下](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/style.css.php#L8561)将部分表格行改为纵向弹性布局。[按钮文件](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/formic/btn.inc.php#L31)运行时还要读取宿主 Eldy 文件。开发说明开头称使用链接，[同步脚本](https://github.com/hyw-one/dolibarr-theme-formic/blob/dc0c83bfc537791ba9e18a4dbcbe76ccc77f70bd/dev/sync-test-theme.sh#L15)实际使用目录镜像。建议写清这些依赖、开关关闭后的降级行为、测试库副作用和可复现的模块配置。

## 六、验证记录与下一轮验收

| 范围 | 已验证 | 仍需回归 |
| --- | --- | --- |
| 代码与资源 | 15 个 PHP 文件语法、2 个 JS 文件语法、3 个 Shell 脚本语法、Python 提交钩子解析通过。0、1、2 三种模式的 CSS 与 manifest 均返回 200，清单可解析 | 在干净 MySQL 环境复跑，加入 CSS 输出、宿主文件存在性、静态资源和缓存命中检查 |
| 视口和外观 | 15 个入口各测浅色与强制深色，在 1440、1180、768、390、320 CSS px 读取布局。含主页、商务、日程、订单列表及两张卡片、新订单、合作方列表及卡片和新建、产品列表及服务卡片、显示设置、CSS 编辑器、发票列表 | 初测服务卡片与发票列表进入拒绝页，补开模块后验证了深色页面，需补测新模块全矩阵。增加浏览器缩放、真实触屏、Safari、Firefox、长文本与 RTL |
| 导航与操作 | 顶部菜单 0–4、侧栏开合、订单勾选、Select2 展开、删除确认框到达。390 px 展开侧栏后可见用户菜单 | 键盘遍历、焦点恢复、只读及外部用户、批操作提交前复核、长列表分页 |
| 编辑器与图表 | 跟随系统模式中 ACE 从 `ace-chrome` 切到 `ace-one-dark` 再恢复。Chart.js 和 CKEditor 的问题见 03、04 | 禁用主题 JS、图表动态更新、富文本多实例和预览、色觉辅助模式、打印 |
| 宿主业务边界 | 创建并回读五笔样例。补开模块后查看新建发票与发货页面 | 未提交删除、发货、开票、付款或邮件。没有验证库存扣减、会计过账、权限矩阵和第三方模块，不对这些流程作通过结论 |

### 建议的最小回归顺序

1. 在专用空库运行两次初始化，确保服务详情可打开，五个参考号各一笔，税额与状态符合上表。异常中断后重试也应能识别残缺数据。
2. 用同一批数据打开订单列表和统计页，分别跑浅色、跟随系统往返、强制深色，再加入单独的浅色背景设置。断言状态文字、金额、草稿扇区和图例可辨。
3. 在订单草稿测试带底色的表格与源码往返。在合作方页面确认复制前没有成功提示。在新订单页确认取消和提交层级清晰。
4. 在 320 和 390 px 开合侧栏、筛选、勾选多行、横向核对金额，确认工具栏不引起整页横向滚动，选中状态在滚动前后持续可见。
5. 在测试库中引入实物订单及部分发货单，按数量核对订单、发货和剩余字段。对删除、批量处理先验证取消路径，再用可丢弃记录验证确认路径。

**交付范围。** 此目录只包含报告和 15 张证据截图。没有更改主题、宿主源代码或开发脚本。报告记录的是指定提交及上述环境的表现，不构成完整无障碍认证。
