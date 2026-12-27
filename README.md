# ChinaWorthSeeing

面向海外游客的中国旅行指南与行程咨询网站，基于 WordPress 和 PHP 开发。当前版本使用 WordPress Studio 在本地演示。原公网展示站已停用。

## 当前功能

- 六城旅行指南、交互式行程地图、景点详情、十二个月份推荐和入境指南。英文月份标题和切换卡片独立于后台语言。
- 美食、历史文化和自然景观支持按地点与类别组合筛选，Payments 页面提供离线货币换算。
- 旅行需求询盘：Fluent Forms 表单，旅行信息与联系方式、国家区号选择、隐私说明。
- WordPress 后台：内容、媒体、用户及权限管理；询盘管理依赖 Fluent Forms。
- 自定义 MU 插件提供导航、轮播交互、表单表现与索引控制。
- [会员插件](wordpress/plugins/chinaworthseeing-user-system/)提供游客注册、登录、个人中心，以及后台 ChinaWorthSeeing Admin 中的会员管理、统计和活动记录。

未完成验收：第三项独立核心业务功能的学校认定、完整内容、当前询盘成功入库及真实邮件收件、毕业设计全部文档和视频。会员及管理员权限已在本地验证。

## 源码结构与依赖

- `wordpress/mu-plugins/`：项目自定义 PHP、CSS、JavaScript 和区号数据。
- `wordpress/plugins/chinaworthseeing-user-system/`：独立会员插件，需复制到站点的 `wp-content/plugins/` 并启用。不要放入 MU 目录。
- `wordpress/plugins/cws-payments-v2/`：独立支付指南和换算工具，同样放入 `wp-content/plugins/` 并启用。
- `scripts/wordpress/`：页面/表单配置与只读验证脚本。
- 依赖：WordPress、Hever/Varia 主题、Fluent Forms、Smart Slider 3；邮件服务须单独配置。
- 生产环境使用 PHP 与 MySQL/MariaDB；WordPress Studio 本地环境使用 SQLite 集成。

仓库包含自定义源码、项目文档、设计材料和图片。[脱敏恢复包](recovery/sanitized-site/)保留了早期展示站的 23 个页面。当前本地演示站的页面、菜单和设置需要单独迁移。第三方主题和插件仍归各自作者所有。

换机步骤见 `docs/handover/NEW-COMPUTER-SETUP.md`，备份与敏感数据边界见 `docs/handover/BACKUP-INVENTORY-2026-09-22.md`。

本机继续开发使用 Studio 的 `ChinaWorthSeeing Graduation Demo`。代码在本仓库修改后须核对并同步到该站点。后台编辑的页面与设置保存在站点数据库中。

## 部署边界

GitHub 是代码托管，不是这个 WordPress 网站的 PHP 服务器。GitHub Pages 不运行 PHP，不能承载真实 WordPress 后台及数据库；不要直接把 PHP 文件发布为 Pages 网站。

学校允许本地部署。完整运营数据库、旧询盘、账号配置、`wp-config.php` 和 Cloudways 完整归档只保存在离线 U 盘，不进入 GitHub。脱敏恢复包不含旧用户、旧询盘或凭据。

已有 WordPress 环境时可把 `wordpress/mu-plugins/` 的项目文件复制到站点对应目录。`apply-*.php` 会修改内容/设置，只能在备份完成、依赖和脚本所需资源已准备好后有选择地执行，禁止对生产站盲目批量运行。`validate-*.php` 用于只读检查。Studio 站点通过 `studio wp eval-file <脚本绝对路径>` 执行。

## 安全与后续版本

不提交后台密码、SMTP/API Key、生产数据库、询盘个人信息或完整运营备份。数据使用脱敏展示副本。可持续提交开发中版本，完成后再创建毕设定稿标签和独立完整备份；后续运营从定稿继续开发，不覆盖定稿。

学校是否认可基于 CMS/插件的开发深度及管理员用户系统，需由指导老师确认；本 README 不代表达标证明。
