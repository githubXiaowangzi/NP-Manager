# NP-Manager

NP管理器是一款 Android 双栏文件管理器，可以管理本地和网络文件、编辑 APK、阅读文档和电子书、处理图片与音视频，也可以通过 APK MCP 让 AI 客户端协助操作。

**最新版本 v3.2.20**（2026-12-14） · [更新日志](http://normalplayer.top/np/updatelog.php) · Android 5.0 及以上 · [下载 APK](http://normalplayer.top:8991/member/view/fileDownload/NP.apk) · [备用下载](http://out.normalplayer.top:8991/member/view/fileDownload/NP.apk)

[官网](http://normalplayer.top/) · [用户手册（Markdown）](manual.md) · [在线手册](http://normalplayer.top/np/manual.php) · [MCP 使用帮助](http://normalplayer.top/np/mcp_help.php) · [MCP 帮助页源码](mcp_help.php) · [关于 NP 管理器](http://normalplayer.top/np/about.php)

作者 吹牛儿 · [2863678687@qq.com](mailto:2863678687@qq.com) · QQ 群 1058551673

## v3.2.20 更新亮点

| 功能 | 可以做什么 |
| --- | --- |
| [VNC 远程桌面](manual.md#57-vnc-远程桌面) | 用触控、虚拟鼠标和键盘操作远程电脑。可按组管理设备、查看在线状态、备份配置和创建桌面快捷方式。 |
| [存储分析](manual.md#54-存储分析) | 按目录和文件类型查看空间占用，批量清理大文件和空文件夹，也可回看上次的分析结果。 |
| [元数据批量工具](manual.md#55-元数据批量) | 统一设置文件修改时间，或将时间整体前移、后移。可单独清除照片的 GPS 信息，也可清除全部 EXIF 数据。 |
| [GIF 工具](manual.md#56-gif-工具) | 查看动图信息、暂停预览、查看帧数并保存当前帧。支持按区间拆帧、多图合成、压缩、变速、倒放和转 MP4。部分操作需要 FFmpeg 插件。 |
| [内置 Python](manual.md#510-在本地终端或通过-apk-mcp-运行-python) | 在终端直接运行 Python 脚本，或在手机上确认后通过 APK MCP 运行。32 位版内置 Python 3.11，64 位版内置 Python 3.13。 |
| [网页布局检查](manual.md#59-通过-apk-mcp-检查网页布局) | 授权后，MCP 客户端可操作和调试内置浏览器，模拟设备，一次检查最多 8 种屏幕尺寸。支持整页或局部截图，最长边可设至 8192 像素。 |

## 功能简介

### 文件管理与传输

- **双栏浏览**　搜索结果可直接显示在主界面。侧栏自动识别插拔的存储卡和 U 盘。支持文件夹别名、角标、书签和文件夹对比。
- **文件操作**　复制、移动、压缩、解压、添加到压缩包和批量删除时可中途停止。支持批量重命名、文本合并和文件夹内的 GBK / UTF-8 编码转换。
- **压缩包**　支持 ZIP、7z、TAR、XZ、LZ4、Zstandard 等格式。可按包内文件夹总大小排序，修复缺少中央目录或结束记录的 ZIP / APK。
- **权限与软链接**　可通过 Root 或 Shizuku 访问受限目录。支持通过 Root、Shizuku 或 SFTP 创建软链接，从属性页跳转到目标。无需特权即可查看本地权限。
- **网络存储**　支持 FTP、FTPS、SFTP、SMB 和 WebDAV。SFTP 可修改权限、所有者和用户组，也可直接打开 SSH 终端。提供 HTTP 服务和配套的电脑端程序，支持手机与电脑在局域网内互传文件。
- **打开方式**　按后缀绑定内置功能或已安装的应用。桌面快捷方式可直接播放音视频、阅读文档和电子书、编辑文本或运行本地脚本，图标可选图片或 SVG。

### 编辑与阅读

- **文本编辑器**　支持语法高亮、十六进制颜色预览、上滑展开符号分组、草稿恢复、文本对比和 XML 格式化。兼容设备可调用系统翻译。
- **十六进制与数据库**　支持十六进制对比、等长修改和成组撤销，也可查看和编辑数据库文件。
- **文档**　预览 Markdown、HTML、OFD、Word、PPT 和 Excel。PDF 支持预览、合并、分割、提取、删页、加密、解除加密限制，以及转 Word、PPT、Excel 或长图。Word 可转 PDF 或长图。
- **电子书与漫画**　支持 EPUB、FB2、TXT 和 CBZ、CBR、CB7、CBT。提供目录、主题、阅读进度、最近阅读、相邻章节预读、翻页动画和自动滚动。可设置屏幕超时、状态栏显隐、朗读引擎和音色。

### 图片、音乐与视频

- **图片工具箱**　支持批量处理、网格或像素切图、拖动切割线、按比例裁剪、逐张保存或打包为 ZIP。可拼接长图、转 PDF、提取帧、对比图片、处理图标密度和 EXIF、编辑点九图片，批量预览和互转 SVG 与 Android VectorDrawable XML。
- **二维码与条码**　可从图片识别，也可用文本、网址、Wi-Fi 信息或联系人生成。
- **音乐播放**　支持歌单、歌词定位、均衡器、睡眠定时、音量快捷档位、静音恢复与撤销。可编辑 MP3、FLAC 标签和内嵌歌词，自定义迷你播放条配色，使用适配日夜模式的桌面封面歌词小组件。
- **视频播放**　支持流媒体、投屏、小窗播放、连播、续播、字幕和音轨切换。
- **音视频处理**　支持音频转换、剪切、合并、变速和响度标准化，以及视频转码、剪切、提取音视频流和自定义 FFmpeg 命令。

### 浏览器、下载器与终端

- **内置浏览器**　支持用户脚本和常用 GM 接口。跨域请求遵循 `@connect` 声明，可缓存和更新 `@require` 依赖。嗅探到的音频可用音乐或视频播放器打开。
- **下载器**　按分辨率排列画质选项，可设置 HLS 画质上限。缺失分片时可单独重试，或跳过缺片继续合并。
- **终端**　支持本地 Shell、Python、SSH 和自定义快捷键栏。运行 `.sh` 脚本前可检查语法、换行符、BOM 和解释器声明。
- **APK MCP**　可按组开关工具，支持电脑与手机文件直传、存储分析、目录对比和批量任务。连接配置、授权说明和工具清单见 [MCP 使用帮助](http://normalplayer.top/np/mcp_help.php)。

### 应用管理与 APK 编辑

- **应用管理**　支持批量冻结、禁用、启用、卸载和提取安装包（含分包）。可管理权限、组件、AppOps、应用数据和备份，查看进程、Activity 记录和界面布局。
- **安装与签名**　支持通过 Shizuku 安装 APK、APKS，将 APKS、XAPK 转为 APK。支持共存、随机签名和 V4 签名（`.idsig`）。分包重签时可保留 V4，签名密钥可重命名或批量删除。
- **APK 与资源**　支持 APK 和 AndroidManifest.xml 对比、对齐优化、数据复用优化、加固判断、伪加密识别与处理。可反编译和回编译 AXML、查看与编辑 ARSC 字符串、翻译 XML 和 ARSC。
- **DEX、JAR 与 Smali**　支持格式互转，DEX 合并、分割、批量修复、属性查看、对比、换包名和批量删除类。可反编译 Class 和 JAR、将 Smali 转为 Java，使用 Dex 编辑 Plus 搜索、编辑 Smali 和查看字符串常量。
- **代码查看**　Smali、Java、AXML 支持语法高亮。可查询 Smali 语法，在编辑器导航中查看方法的 CodeOffset、IR 和执行流程图。
- **SO 编辑器**　支持 SO 对比、字符串常量查看以及伪代码、汇编和控制流图联动定位。SO 编辑器与 MCP 均可解析多架构 Flutter / Dart AOT 快照，查看类、函数、对象池和引用，等长修改可编辑的字符串。
- **混淆与保护**　支持 APK、DEX、JAR 混淆与字符串加密、控制流混淆 8.0、超级混淆、多 DEX 和四大组件混淆、混淆字典提取。支持自定义资源混淆字典、资源反混淆、资源 ID 加密与 `assets`、`res` 文件保护。VM 保护可按注解、类名和方法名配置，另有 DEX 虚拟化、Dex2C、函数抽取壳和 SO 保护。
- **其他 APK 工具**　支持 DEX 字符串解密、DEX 混淆对抗，以及添加日志、弹窗、对话框、禁止截屏、Xposed 检测和崩溃日志记录。完整列表见[手册中的 APK 功能索引](manual.md#8-apk-功能全量索引)。

### 其他工具

- **网络工具**　NPMan 支持接口请求、Ping 测试、读取 HttpCanary 请求文件和上传二进制请求体。还可查看实时连接、诊断 DNS 和 TCP、跟踪路由、发现局域网服务和计算子网。
- **数据转换与密码箱**　支持 JSON 可视化、格式化、校验、压缩、转义和 XML 互转。提供 Base64、Base32、Base58、Base85、Base91、Unicode、摩斯电码、古典密码、HTML 实体、二进制、AES、DES、XOR、哈希、TOTP、HOTP、JWT、PEM / DER / JWK 转换和 RSA / ECC 密钥检查等离线工具。
- **实用工具**　提供屏幕取色器、屏幕标尺、分贝测试仪和字体预览器。

## APK 功能截图

![apk功能](https://img-blog.csdnimg.cn/6e0ac9825b8f429a8d8a71d857773351.jpeg#pic_center)

### 控制流混淆

![控制流混淆](https://img-blog.csdnimg.cn/900674aee68f43f8ab4af30e3a403dfd.jpeg#pic_center)

#### 控制流混淆之前

![控制流混淆之前](https://img-blog.csdnimg.cn/1340c06a75c34daba2e7267645fe1c93.jpeg#pic_center)

#### 控制流混淆之后

![控制流混淆之后](https://img-blog.csdnimg.cn/e78889f7b35449b08887d9afd0e746ea.jpeg#pic_center)

## 使用说明

该APP的想法是和大家一起交流学习技术(该App自身无技术含量，纯属娱乐)，目前版本有很多bug，后面再陆续完善，增加一些可能有意思的小功能。

## 感谢

首先向MT致敬，MT对很多细节的处理非常到位，对使用者非常用心（MT-非常NP），其次是向PanGolin致敬，UI框架参考了AX。

- 感谢一瑞为NP管理器设计图标；
- 感谢Momsg的长期帮助与监督；
- 感谢负一提供的Modex3.0；
- 感谢mao在github上开源的nmmp；
- 感谢milk(CodingGay)在github上开源的另一种控制流混淆(BlackObfuscator)；
- 感谢Rosemoe在github上开源的sora-editor；
- 感谢LSPosed在github上开源的LSPatch；
- 感谢luoyesiqiu在github上开源的dpt-shell；
- 感谢TimScriptov将该App翻译成Russian的贡献；
- 感谢94KONG对App修正Russian翻译的贡献；
- 感谢Burhan 2010将App翻译成Turkish的贡献；
- 感谢Infiltrovat将App翻译成Portuguese的贡献；
- 感谢MinhNhựtNguyễnHoàng将App翻译成Vietnamese的贡献；
- 感谢QUÂNANDROID修正Vietnamese翻译的贡献；
- 感谢zEiox将App翻译成Spanish的贡献；
- 感谢Hamad Khalifa将App翻译成Arabic的贡献;
- 感谢Ahmad Fardin (أحمد فردین)将App翻译成Persian的贡献；
- 感谢Saif AL-iraqi修正Arabic翻译的贡献；
- 感谢SharkFall提供的SFSignKiller；
- 感谢难忘的旋律(nwdxlgzs)提供的v3签名读取方案；
- 感谢Eirv提供的EirvSignKiller、FancyBypass；
- 感谢LingXing提供的SRPatch；
- 感谢Hacen HADDU将App翻译成French的贡献；
- 感谢平凡を人生对本App图标进一步修改完善的贡献；
- 感谢فردین صلاح الدین对APP波斯语翻译的校正以及smali语法波斯语翻译的贡献；

## 常见闪退原因

* Root的手机闪退概率高
* 有xp环境的容易闪退
