
        <!-- ========== Header ========== -->
        <div class="header">
            <h1>NP Manager MCP Service</h1>
            <p>Through the MCP protocol the AI assistant can read, improve and complete the APKs on your device &mdash; for learning, research, better quality and real value.</p>
            <span class="badge" id="tool-count-badge">Counting tools&hellip;</span>
        </div>

        <!-- ========== Part 0: capability guide ========== -->
        <div class="card">
            <h2>See what it can do for you</h2>
            <p class="intro-lead">
                In one sentence: <strong>hand the APK to the AI, talk like a human, get results.</strong>
                The MCP tools cover the whole loop &ldquo;understand &rarr; optimize &rarr; build &rarr; sign &rarr; install &rarr; verify&rdquo; &mdash;
                the AI opens the APK on the device directly, reads and improves Smali, layouts, the resource table, Dex and even native libraries,
                then signs it and installs it back on the phone to show you. No decompiler, no command line &mdash; if you can chat, you can use it.
            </p>
            <p class="intro-lead" style="margin-bottom:10px;"><strong>What one sentence can achieve:</strong></p>
            <ul>
                <li><strong>App research</strong>: understand permissions and components, verify where the signature comes from, study the code structure and implementation ideas &mdash; read an app the way you read an open-source project</li>
                <li><strong>Experience tuning</strong>: remove redundant code and unused resources, trim languages on demand &mdash; lighter, faster and more battery-friendly</li>
                <li><strong>Localization / text edits</strong>: add, change and remove locales in resources.arsc, fill in translations in bulk &mdash; speak your users' language</li>
                <li><strong>UI improvements / new features</strong>: add, remove and change layout elements, pack local images into drawables in one step &mdash; see the result immediately</li>
                <li><strong>Dex housekeeping and refactoring</strong>: add classes, batch-remove unused ones, rename packages and classes to a clean shape &mdash; references and the manifest stay in sync</li>
                <li><strong>Customization and repair</strong>: adjust the app identity for test scenarios, patch at Smali / byte / SO level, fix long-standing issues</li>
            </ul>
            <p class="intro-lead" style="margin-top:14px;">
                <strong>What we hope for:</strong> may these capabilities serve <strong>understanding how things work</strong>, <strong>better experiences</strong> and <strong>better apps</strong> &mdash;
                learning, quality and value; please respect the work of developers and follow the law and license terms.
            </p>
            <p class="intro-lead" style="margin-top:18px;margin-bottom:12px;">Not sure how to start? Just say it like this (replace <span class="path">/xxx/&hellip;</span> with your own path):</p>

            <div class="example-box">
                <span class="example-label">Example 1 &middot; Bulk resource-table work + full build</span>
                <div class="example-text">&ldquo;Trim the multi-language string resources of <span class="path">/xxx/xxx/xxx.apk</span>, add Chinese and English translations, make Japanese the default language, then build, sign, verify and install it on the phone and run it.&rdquo;</div>
            </div>

            <div class="example-box">
                <span class="example-label">Example 2 &middot; UI improvement + new resources + image packing</span>
                <div class="example-text">&ldquo;Improve <span class="path">/xxx/xxx/xxx.apk</span> for me: add a &lsquo;Test&rsquo; button below the &lsquo;Copy registration code&rsquo; button; both its text and the Toast it shows (hello, np mcp) must reference resources.arsc resources; pack the background image <span class="path">/xxx/xxx.png</span> as a drawable; when done, compile, sign and install it on the phone automatically.&rdquo;</div>
            </div>

            <div class="example-box">
                <span class="example-label">Example 3 &middot; Dex housekeeping (slimming)</span>
                <div class="example-text">&ldquo;Study the structure and references of an old legacy SDK inside <span class="path">/xxx/xxx/xxx.apk</span>: batch-remove the classes that are no longer used, rewrite the references cleanly, rename the package to a conventional form, then build, sign and install it back on the phone to verify everything works.&rdquo;</div>
            </div>

            <p class="intro-lead" style="margin-top:18px;">
                And then? Put this page's address into your MCP client (for example Claude) and just say your first sentence &mdash;
                the AI picks the tools, walks the workflow and installs the app back on the phone to verify; you just accept the result.
            </p>
        </div>

        <!-- ========== Part 1: tutorial ========== -->
        <div class="card">
            <h2>Tutorial</h2>
            <p style="margin-bottom:16px;">Using <a href="https://rikka-ai.com/download" target="_blank">RikkaHub</a> as an example, this shows how to configure and use the NP Manager MCP service.<br>
            RikkaHub is a clean, powerful Android AI chat client that supports OpenAI, Google, Anthropic, DeepSeek and other mainstream APIs.</p>

                <div class="step">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <p><strong>Download and install RikkaHub</strong></p>
                        <p>Visit <a href="https://rikka-ai.com/download" target="_blank">rikka-ai.com/download</a>, download the APK and install it on the device; you can also use the direct link below (arm64-v8a, no need to visit the site).</p>
                        <p><a href="https://normalplayer.top:9443/member/view/fileDownload/RikkaHub_3.1.1.apk" download style="display:inline-block;padding:8px 18px;border:1px solid #4a90d9;border-radius:6px;color:#4a90d9;text-decoration:none;font-weight:bold;">&darr; Download RikkaHub 3.1.1 (arm64-v8a)</a></p>
                    </div>
                </div>

            <div class="step">
                <div class="step-num">2</div>
                <div class="step-content">
                    <p><strong>Add an AI provider</strong></p>
                    <p>Open RikkaHub, tap <span class="code">Settings</span> at the bottom left, go to <span class="code">Providers</span> and add the AI service you use (such as DeepSeek or OpenAI), then set the model to use.</p>
                </div>
            </div>

            <div class="step">
                <div class="step-num">3</div>
                <div class="step-content">
                    <p><strong>Configure the MCP server</strong></p>
                    <p>In RikkaHub settings find <span class="code">MCP servers</span> and add a new MCP:</p>
                    <ul>
                        <li>Name: <span class="code">NPMCP</span> (any name works)</li>
                        <li>Enabled: turn the switch on</li>
                        <li>Transport type: choose <span class="code">Streamable HTTP</span></li>
                    </ul>
                    <div class="img-wrap">
                       <img src="./images/s3.jpg" alt="Screenshot of MCP server configuration"/>
                    </div>
                </div>
            </div>

            <div class="step">
                <div class="step-num">4</div>
                <div class="step-content">
                    <p><strong>Start the NP Manager MCP service</strong></p>
                    <p>Open NP Manager, go to <span class="code">Tools &rarr; APK MCP</span> in the left drawer and tap <span class="code">Start service</span>.</p>
                    <div class="highlight">Once the service is running, tap the LAN address to copy the service URL; it looks like <code>http://192.168.x.x:8787/mcp</code></div>
                </div>
            </div>

            <div class="step">
                <div class="step-num">5</div>
                <div class="step-content">
                    <p><strong>Enter the service address</strong></p>
                    <p>Paste the address copied in the previous step into the <span class="code">Service URL</span> field of the RikkaHub MCP configuration and save.</p>
                    <div class="img-wrap">
                       <img src="./images/s5.jpg" alt="Screenshot of entering the service address"/>
                    </div>
                </div>
            </div>

            <div class="step">
                <div class="step-num">6</div>
                <div class="step-content">
                    <p><strong>Start a new chat</strong></p>
                    <p>Go back to the RikkaHub home screen, tap <span class="code">New chat</span> and pick the model you configured below.</p>
                </div>
            </div>

            <div class="step">
                <div class="step-num">7</div>
                <div class="step-content">
                    <p><strong>Enable the MCP tools and start using them</strong></p>
                    <p>In the chat screen, tap the <span class="code">+</span> next to the input box, choose <span class="code">MCP servers</span> and enable <span class="code">NPMCP</span>.</p>
                    <div class="highlight">Now you can let the AI assistant call NP Manager's MCP tools in the chat! For example:<br>
                    <em>&ldquo;List every app installed on my phone&rdquo;</em><br>
                    <em>&ldquo;Show me the files in /sdcard/Download/&rdquo;</em><br>
                    <em>&ldquo;Analyze the permissions and components of this APK&rdquo;</em></div>
                    <div class="step-images">
                       <img src="./images/s7-1.jpg" alt="Enabling MCP, step 1"/>
                       <img src="./images/s7-2.jpg" alt="Enabling MCP, step 2"/>
                       <img src="./images/s7-3.jpg" alt="Enabling MCP, step 3"/>
                    </div>
                </div>
            </div>

            <h3>Access token authentication (optional)</h3>
            <p>Open <span class="code">Tools &rarr; APK MCP</span>, tap <span class="code">Settings</span> and open <span class="code">Access token authentication</span>. Create one or more named tokens and enable authentication. After that, every client request must carry a token:</p>
            <ul>
                <li>Clients with a Bearer Token field: paste the token itself (it starts with <span class="code">npmcp_</span>).</li>
                <li>Clients configured with a custom header: <span class="code">Authorization: Bearer &lt;token&gt;</span>.</li>
                <li>The <span class="code">/mcp/health</span> probe also needs the same header while authentication is enabled.</li>
            </ul>
            <div class="highlight">Tokens only identify clients; they do not encrypt traffic, so use them on trusted LANs only. After creation you can tap a token in the list to view details, copy or rename it. Revoking a token removes access for clients using it.</div>

            <div class="divider">&middot; &middot; &middot;</div>

            <h3>Tips</h3>
            <ul>
                <li>Make sure the phone and the AI client are on the same LAN, or forward the port on the phone</li>
                <li>The MCP service supports several clients at once, each with its own session</li>
                <li>If the service address changes, simply update it in RikkaHub</li>
                <li>The port and the maximum number of retained sessions can be set in the MCP dialog</li>
                <li>The service stays alive with a foreground notification and a CPU WakeLock and does not request Wi-Fi control; if the LAN connection is unstable, disable Wi-Fi sleep manually and add NP Manager to the battery-optimization allowlist</li>
                <li>Long tasks such as compression, signing and APK comparison are still limited by the MCP client's tool timeout; the service log records requestId, tool name and elapsed time so interruptions can be traced</li>
                <li>Occasional &ldquo;connection refused / Failed to connect&rdquo; errors usually mean the service process dropped or the phone slept and lost the network: sessions and uncommitted edits are stored on disk, so once the service is back just reopen the same APK and continue &mdash; no work is lost; brief connection refusals during hot updates or a manual service restart are expected, just retry as-is after reconnecting</li>
            </ul>
        </div>

        <!-- ========== Part 2: tool reference ========== -->
        <div class="card">
            <h2>Available tools</h2>
            <p style="margin-bottom:16px;">All groups are on by default except Remote servers (SSH/SFTP), which stays off until you enable it in MCP settings &gt; Tool groups. Other groups can be trimmed with Basics only and enabled as needed. If Python, FFmpeg, TermEx, terminal plugin or Linux tools are missing, enable Shell and Python and refresh the tool list in your client. Changes take effect immediately. Calling a disabled tool returns TOOL_DISABLED.</p>

            <div class="tool-grid">
                <nav class="group-nav" id="group-nav"><a href="#grp-1" data-target="grp-1">Open app</a><a href="#grp-2" data-target="grp-2">Inspect</a><a href="#grp-3" data-target="grp-3">Edit content</a><a href="#grp-4" data-target="grp-4">Dex</a><a href="#grp-5" data-target="grp-5">SO libs</a><a href="#grp-6" data-target="grp-6">Build &amp; install</a><a href="#grp-7" data-target="grp-7">Sessions</a><a href="#grp-8" data-target="grp-8">Files</a><a href="#grp-9" data-target="grp-9">Helpers</a><a href="#grp-10" data-target="grp-10">Remote</a></nav>
                <div class="tool-group" id="grp-1">
                <div class="tool-group-title">Step 1 &middot; Open the app<small>Every APK workflow starts here</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_open</div>
                    <div class="tool-desc">Opens an APK and creates a workspace: the class list is prepared first and the search warms up in the background; queue reasons are visible, and switching APKs keeps the old workspace and its unsaved edits. The XML decode cache reports its state honestly in three steps &mdash; never scanned, partially scanned, fully scanned &mdash; and a finished scan still names the entries that failed to decode and lists them. Plain-text XML is searched as text, and uncovered ranges are never passed off as 100% coverage.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_list_available_apks</div>
                    <div class="tool-desc">Finds APKs you can open and groups build outputs that share a name; cleanup candidates can be previewed, but every item still has to be checked before deletion.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_pull_apk</div>
                    <div class="tool-desc">Extracts an installed app into an APK file &mdash; the first step when studying an installed app. The response reports total and per-file elapsed time so large packages hold no surprises.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_edit_open</div>
                    <div class="tool-desc">Starts an edit session; every later change happens inside the session and never touches the source APK. Leftover sessions from earlier work are reported with cleanup advice.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_close</div>
                    <div class="tool-desc">Deletes a temporary workspace that is no longer needed; resource and code-reference prewarming is stopped first, and while work is still running the directory is kept with a retry hint. Historic workspaces stay untouched.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_release_cache</div>
                    <div class="tool-desc">Frees the cache held by one workspace when memory is tight without closing it; choose a soft release to keep decoded resource results, so later reads do not pay the parsing cost again.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-07</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-2">
                <div class="tool-group-title">Understand it first &middot; Inspect and analyze<small>Info, permissions, code and resources &mdash; a full check-up</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_get_apk_info</div>
                    <div class="tool-desc">The basic profile of an APK: package name, version, size, permissions and components. Use it to get your bearings first. .apks/.xapk/.apkm bundles are read from the base APK inside.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_manifest</div>
                    <div class="tool-desc">The app's &ldquo;manual&rdquo;: permissions, launch screen and every component declaration.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_list</div>
                    <div class="tool-desc">Lists the classes, files and resources inside an APK; an expired workspace or session tells you to reopen, trimmed output still keeps complete errors, and reading the baseline warns that session changes are not included. When resource names are obfuscated, search by the 0x-prefixed resource id (such as 0x7f08), and a zero-hit result offers an alternative query. For package files you can pass fields to return only name/size and cut a paged response by more than half. New &ldquo;text entries&rdquo; view: finds entries whose content really reads as text and reports a probed encoding (UTF-8 first, then GBK/GB18030); binary XML, the resource table and dex under res/ never mix in, so editable files can be picked without trial reads.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_search</div>
                    <div class="tool-desc">Searches code, resources and SO symbols in the APK; first-time prewarming of large packages is staggered with indexing, and when memory runs short the failing stage and a retry suggestion are reported. Smali regex supports ^/$ line anchors. Cold XML layout scans have a budget: on timeout it returns partial plus coverage, a zero-hit result says &ldquo;coverage incomplete&rdquo; outright, and replaying the call as hinted resumes until coverage converges; pass &ldquo;no budget&rdquo; for a complete answer in one call, and large cold packages automatically turn into a background job (job id, duration estimate range and live decode progress) instead of blocking the client into a timeout. Reading a single layout file does not wait for prewarming &mdash; just that entry is decoded on demand and returned in milliseconds.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_prewarm_status</div>
                    <div class="tool-desc">Shows queueing, progress and failure counts separately for SO string and symbol prewarming, which helps when the first search feels slow; checking progress never starts a job.</div>
                    <span class="tool-tag">Read-only</span>
                    <span class="tool-birth">2026-10-16</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_outline_class</div>
                    <div class="tool-desc">Shows the methods and fields of a class; a dex_class locator is required, and a className passed by mistake gets an explicit hint about the correct form.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_read_text</div>
                    <div class="tool-desc">Reads code, layouts and text inside an APK &mdash; read before editing; the default compact mode folds educational notes into short markers (pass compact=false for the full explanations), and a baseline read warns that session changes are not included. Pass encoding to display GBK and other non-UTF-8 files correctly (encoding probing tries UTF-8 first and only reports GBK/GB18030 when the bytes are not UTF-8; if detection fails, content is shown as UTF-8 with a possible-garbling note); such files cannot be edited as text and need a byte-wise write-back. The response carries both a text-domain and a byte-domain version id so the wrong one is never passed.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_read_resource</div>
                    <div class="tool-desc">Reads a resource's current value and reference chain; single or batch reads, compact by default, baseline risk flagged while an edit session exists, and wrong arguments point at the exact spot. Binary file resources such as icons return their in-package file path (rawValueFallback flag) ready for extraction; variant=* returns every locale and density variant at once.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_read_resource_tree</div>
                    <div class="tool-desc">Browses resource types and locale configurations, filtered by type and kept folded; after expanding, copy the exact config path, and repeated baseline warnings are folded. In the expanded view a type lists at most 20 config nodes by default (multi-locale or multi-density packages no longer flood the response), with the total and a remaining entry shown on the type node; pass configLimit to adjust or 0 for everything. In windowed reads entryOffset is the skip count inside matched entries, and an out-of-range value fails explicitly with an alternative direct-by-id path.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_read_bytes</div>
                    <div class="tool-desc">Reads the raw bytes of a file inside the APK, for verifying binary content.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_signature</div>
                    <div class="tool-desc">Shows who signed the app, which certificate was used and whether it has been repackaged. .apks/.xapk/.apkm bundles use the base APK inside.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_entry_type</div>
                    <div class="tool-desc">Identifies what a file inside the APK really is (zip/png/dex/arsc/json/prof and so on) from its header rather than its extension.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_diff</div>
                    <div class="tool-desc">Compares two APKs: classes, methods and files listed item by item &mdash; use it before and after a change. Results are grouped as added/removed/modified, so switch category as hinted when reviewing modifications. For large packages pass dexEntries to compare only the changed dex files (the build response lists them), or use the background mode when a full comparison is too slow. diffType=so compares native libraries read-only: either side may be a standalone ELF file or an exact archive entry (entryA/entryB are case-sensitive and the first SO is never auto-picked), producing three independent verdicts &mdash; file bytes, structure, functions &mdash; with per-domain coverage; functions are compared only for symbol-confirmed ranges whose size maps fully to executable bytes, while zero size, duplicate names or unknown ranges are always marked &ldquo;needs review&rdquo; instead of pretending to match. Archive-versus-file comparisons are supported too.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_so_diff_read</div>
                    <div class="tool-desc">Reads a comparisonId produced by np_apk_diff with diffType=so: page by domain, category or search term, inspect an itemId's metadata, hex bytes or function assembly (bounded window), and close it when done. Results are bound to the current MCP session and expire after 15 idle minutes or 2 hours; paging reuses the same snapshot instead of rerunning the analysis. Across architectures, structure, dependencies, symbols and bytes stay readable while the function domain is explicitly marked &ldquo;not comparable&rdquo;.</div>
                    <span class="tool-tag">Read-only</span>
                    <span class="tool-birth">2026-10-30</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_xref_resource</div>
                    <div class="tool-desc">Shows where a resource is defined and where it is used; file resources list the actual file path for each locale or screen configuration.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-3">
                <div class="tool-group-title">Make changes &middot; Content editing<small>Edit code and text, swap images, add or remove files</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_edit_text</div>
                    <div class="tool-desc">Edits code and layout text inside an APK session, locating by text, line or element; read first, then edit &mdash; wrong arguments reject the whole batch so content is never lost by accident.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_read_java</div>
                    <div class="tool-desc">Converts a class's Smali into readable Java; when conversion is not possible it falls back to a Smali pseudo-code view (with .line debug noise folded by default &mdash; pass includeLineInfo=true for the raw view).</div>
                    <span class="tool-tag">Read-only</span>
                    <span class="tool-birth">2026-10-05</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_edit_resource</div>
                    <div class="tool-desc">Edits the resource table: strings, styles and locale configurations are all added, changed and removed here; one call can batch many items, a failure rolls back the whole batch instead of leaving half-applied changes, and a dry run previews the per-item add/change/delete list first. Cloning a locale configuration accepts real language codes and explains unsupported ones; specific entries can be excluded along the way, rewriting a cloned config takes a single item, batch deletion has a confirmation gate, and entries missing from a whole-config replacement are highlighted at the top level.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_common_edit</div>
                    <div class="tool-desc">Changes settings such as app name, version name and icon in one sentence; every write is read back and verified, so there are no fake successes. Signing follows the Auto-Sign setting: when off, the output keeps the source legacy v1 data without re-signing and the default name gains an _unsigned suffix.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_edit_package_name</div>
                    <div class="tool-desc">Changes the app's package name (its identity), useful when several builds must be installed side by side for testing. Every leftover occurrence of the old package in the manifest (file, line, attribute) is listed, so no manual global search is needed. For a random package name unrelated to the original, just enable the random option (the generated name is equally valid and works on Android 5+). Signing follows the Auto-Sign setting: when off, the output keeps the legacy v1 data without re-signing and the default name gains an _unsigned suffix.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_patch_bytes</div>
                    <div class="tool-desc">Inserts, deletes or replaces file bytes inside the APK, with a preview first; written content is verified afterwards and restored on failure, with an explicit notice if even the rollback fails. Use the byte-domain version (byteTargetVersion from read_bytes or read_text); passing a text-domain version errors explicitly and returns the correct value.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_write_entry_bytes</div>
                    <div class="tool-desc">Writes a whole file into the APK in one call: supply hex or base64 bytes, so GBK and other non-UTF-8 text or small binaries no longer need a temporary file; writes are transaction-checked and roll back on failure.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-10-23</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_add_files</div>
                    <div class="tool-desc">Adds new files to the APK; when replacing an existing file it echoes the old size, old version and old CRC32 of the overwritten content for later auditing.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_add_drawable</div>
                    <div class="tool-desc">Turns one image into an in-app image resource in a single step; use it to add icons or change backgrounds.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-28</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_delete_files</div>
                    <div class="tool-desc">Deletes files from the APK; when the file backs an image resource registered in this session, the resource registration is removed along with it.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_extract_files</div>
                    <div class="tool-desc">Exports files from the APK to phone storage.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-4">
                <div class="tool-group-title">Dex-level operations<small>Add, remove, inspect and rename classes</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_stats</div>
                    <div class="tool-desc">Shows the scale of the code: how many classes and methods, and how they are distributed; multiple classes.dex files appear in natural numeric order, and repeated queries reuse the content-version cache.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_xref</div>
                    <div class="tool-desc">Answers &ldquo;who uses this class or method&rdquo; before code is deleted or changed; Unicode-obfuscated class names such as PUA characters are supported too.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_patch_instructions</div>
                    <div class="tool-desc">Patches code by instruction position, including several places in one call; when conditions allow, the build is fast, otherwise the reason is explained and a full build is used.</div>
                    <span class="tool-tag destructive">Write</span>
                    <span class="tool-birth">2026-10-05</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_delete_classes</div>
                    <div class="tool-desc">Batch-deletes unneeded classes, optionally whole packages. The impact is previewed first and reaches hidden dangling references such as leftovers from before a rename, and the build check blocks once more.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_add_class</div>
                    <div class="tool-desc">Adds a new class to the app; the result carries a classTargetVersion per new class for later edits. Without an explicit placement it picks the cheapest option, so a large package never re-encodes every dex just to add one class; the first add on a large package automatically continues in the background and notifies you instead of making you wait.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_create</div>
                    <div class="tool-desc">Creates a new dex code file.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_rename_class</div>
                    <div class="tool-desc">Renames a class and automatically updates every place that uses it.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_rename_package</div>
                    <div class="tool-desc">Renames a whole package and synchronizes every reference. Both preview and the actual rename switch to a background job on large packages and can be cancelled at any time; the first duration estimate errs on the safe side and is calibrated from real measurements afterwards.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-5">
                <div class="tool-group-title">Native (SO libraries)<small>Analyze and modify native code</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_inspect</div>
                    <div class="tool-desc">Inspect SO architecture, symbols and available Flutter/Dart metadata.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_read_items</div>
                    <div class="tool-desc">Browse ELF lists, Dart classes, methods, fields, pool entries, references and calls.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_map_address</div>
                    <div class="tool-desc">Map SO offsets and addresses to ELF and Dart functions.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_disassemble</div>
                    <div class="tool-desc">View assembly by address or name, including Dart aliases and pool strings.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_xref</div>
                    <div class="tool-desc">Find direct SO references by address, Dart method name or alias.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_function_cfg</div>
                    <div class="tool-desc">Inspect control flow and branches by function name or Dart alias.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_pseudocode</div>
                    <div class="tool-desc">Read pseudocode for one SO function, including Dart names and pool strings.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-06</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_patch_instructions</div>
                    <div class="tool-desc">Patches SO assembly instructions for ARM, Thumb, ARM64, x86 and x64, with optional CPU extensions; it shares validation with the UI, so open an edit session first.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_patch_string</div>
                    <div class="tool-desc">Edit SO strings in a session. Keep Dart lengths and test shared references.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-6">
                <div class="tool-group-title">Build and install<small>Check, package, sign, install, launch</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_edit_check</div>
                    <div class="tool-desc">Checks resources, code and leftover references before packaging, reports pass or fail and predicts the code-patch path under default options; the actual result appears after the build.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_session_diff</div>
                    <div class="tool-desc">Reconcile before building: see in one call which classes and methods this session changed relative to the original package and where, including binary patches inside SO files &mdash; no need to build first. An empty change set is stated outright.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-09</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_verify_dex</div>
                    <div class="tool-desc">Checks static risks in the APK code and can combine with system verification, processing class by class to lower peak memory; an incomplete check is marked explicitly and must not be treated as a whole-package pass.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-28</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_verify_status</div>
                    <div class="tool-desc">Check queue time, phone approval and live SSH output, or cancel a running job.</div>
                    <span class="tool-tag">Read-only</span>
                    <details><summary>Usage and errors</summary>Use the original jobId and includeResult=true to retrieve the result. Check status before retrying after a disconnect. In the same session, use cancel=true for cancellable jobs. Completed writes remain in effect.</details>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_build</div>
                    <div class="tool-desc">Packages the session changes and, following the app Auto-Sign setting, either signs the output or (when the setting is off) publishes it unsigned with the source's legacy v1 signature data kept as-is (not installable, default name uses _unsigned; call np_sign_apk if you need a signature). Shows the real patch path or the reason for re-encoding; automatic cleanup can be skipped for one run, and cleanup protects the APK just produced. Pass outputPath to drop the artifact straight into the target directory and save a copy; the build includes every gate, so a successful artifact is the authoritative result and no extra edit check is needed. Historic failures count only real write failures &mdash; bad arguments or encoding/version guards do not.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_build_plan</div>
                    <div class="tool-desc">Shows pending changes, check results and recommendations before building; willSign follows the app Auto-Sign setting (false warns that the build will be unsigned); automatic cleanup candidates can be previewed without deleting files or changing preferences.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_sign_apk</div>
                    <div class="tool-desc">Signs an APK &mdash; an unsigned APK cannot be installed. Explicit signing tool: it always signs regardless of the Auto-Sign setting, so use it after an unsigned build or when a different signature is wanted. .apks/.xapk/.apkm bundles re-sign every inner APK and are repacked.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_install</div>
                    <div class="tool-desc">Installs or reinstalls an APK; a system confirmation dialog needs a human, and the result keeps the pre- and post-install states plus the related task, stating clearly when something cannot be confirmed. Unsigned outputs and stale legacy-v1 outputs are detected by content (copied/renamed files and other editing-tool outputs included) and rejected with a clear error telling you to sign with np_sign_apk first. A .apks/.xapk/.apkm bundle can be installed directly. Install failures and timeouts include the underlying system reason (for example INSTALL_FAILED_INSUFFICIENT_STORAGE), the PackageInstaller status and a free-space probe; when free space is smaller than the APK size the install fails fast instead of only reporting a timeout.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_launch</div>
                    <div class="tool-desc">Launches an installed app and verifies it reaches the foreground; if the launch output clearly indicates a system restriction, the evidence and troubleshooting advice are included.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_display_open</div>
                    <div class="tool-desc">Opens an app on a background screen and leaves yours free. Needs Root or Shizuku and Android 11+. If Shizuku is root, NP starts a separate host and does not change its uid.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-11-18</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_display_close</div>
                    <div class="tool-desc">Closes the virtual display and returns moved apps. If a return fails, the display stays open.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-11-18</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_display_action</div>
                    <div class="tool-desc">Taps, swipes, or types on the open virtual display. A failure stays off the main screen.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-11-18</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_screenshot</div>
                    <div class="tool-desc">Captures the current screen as an image; you can wait for a given app to reach the foreground, and a wrong app triggers an explicit warning. If the foreground is not the target at capture time, the file is saved as &ldquo;path + .mismatch&rdquo; by default so another app's screenshot cannot pass as evidence (savedTo/capturedPackage report the real file and the package actually captured; captureOnMismatch=true restores the old behavior).</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-30</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_status</div>
                    <div class="tool-desc">Check Root, Shizuku and other backends, plus the latest WebView connection status.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-03</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_ui_dump</div>
                    <div class="tool-desc">Dumps the widget tree of the current page so the AI can see what is on screen; with a package name only that app's widgets are returned, keeping other apps' UI out; unavailable without Root or Shizuku.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-30</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_ui_assert</div>
                    <div class="tool-desc">Asserts whether a widget exists or not and returns pass or fail automatically; when the target app is not in the foreground the result is treated as &ldquo;undecided&rdquo;, so another app's text can never fake a pass; a long cold start is stated instead of hanging, and a Toast appearing is detected automatically (window only, no text) while the text itself still needs a visual check.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_ui_click</div>
                    <div class="tool-desc">Clicks a widget on screen, optionally with a screenshot as evidence; if the app was pushed to the background it is brought back before clicking, and with a package name the widget is searched only in the target app to avoid hitting a same-named button elsewhere. Add expectToast to confirm a Toast appeared.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_ui_input</div>
                    <div class="tool-desc">Types text into an input field; a backgrounded app is brought back first. After typing, the field is read back to confirm the text really landed, and a failed write retries once and reports honestly.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_logcat</div>
                    <div class="tool-desc">Reads device logs with time-range and crash-buffer queries and reports the coverage window; with sinceMs the filter runs before truncation, so the first page lands near the target moment, and an unfinished page returns a time-shifted continuation cursor. A requested window older than the buffer says &ldquo;no logs in window&rdquo; instead of passing boundary data off as content; package filtering falls back to several process-lookup strategies or a package-name match rather than failing; cross-package observation is limited, so do not judge crashes from it &mdash; use the crash-report tool for stability. Output lines are capped with a size estimate, oversized crash stacks are trimmed as whole events and the exception header stays complete.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_crash_report</div>
                    <div class="tool-desc">Searches persisted Java/native crashes, ANRs and available tombstone summaries by package within a bounded budget; on timeout it returns partial results instead of hanging. When the process dies right after a tap, use it to find the cause first, then retry the UI verification.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-02</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_smoke_test</div>
                    <div class="tool-desc">A one-call smoke test: launches the app, clicks and inputs in order, asserts, screenshots and reads logs; assertions judge against the latest UI after each step, the keyboard is dismissed after input, and a lost foreground is recovered before continuing; a server-side time budget keeps even long step lists from timing out the client.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_runtime_report</div>
                    <div class="tool-desc">After user consent, collects installed-app info, the current screen, screenshots and log evidence; crash detection merges logs with the system DropBox records on disk, two sources in one (a crash right after install that never reaches logcat is still detected, and only the last 30 minutes count to avoid historic false positives); a stage skipped for budget is not a failure and only real failures mark partial and are named; this is auxiliary diagnosis, not formal acceptance.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_hash_files</div>
                    <div class="tool-desc">Compares file fingerprints before and after a build to confirm the change really made it into the package.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-7">
                <div class="tool-group-title">Session management<small>Review and clean up edit sessions</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_session_list</div>
                    <div class="tool-desc">Lists every edit session with what each one changed at a glance; when a write conflict appears, look here to see who holds the lock.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-28</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_session_delete</div>
                    <div class="tool-desc">Deletes edit sessions that are no longer needed &mdash; housekeeping.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-28</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_session_gc</div>
                    <div class="tool-desc">Previews, then batch-cleans stale edit sessions; uncommitted changes are protected by default, so nothing is deleted by accident.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-8">
                <div class="tool-group-title">Files and system<small>Phone file operations, useful beyond APKs</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_list_directory</div>
                    <div class="tool-desc">Lists what is inside a phone folder &mdash; for finding files; places you cannot access are disclosed honestly instead of appearing as an empty folder, and partially visible directories such as /data are marked incomplete.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_get_file_info</div>
                    <div class="tool-desc">Shows file size and modification time and confirms whether a file exists; privileged channels give an explicit readable/writable verdict and mark it when it cannot be determined.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_search_text_in_files</div>
                    <div class="tool-desc">Searches text across many files and skips binaries automatically; large directories are paged, and an unfinished page returns a continuation token to hand back for the next scan.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_search_text</div>
                    <div class="tool-desc">Searches text inside a single file with regex and paging, with 1-based match line numbers; paging hands over to the continuation tool as hinted.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_read_text</div>
                    <div class="tool-desc">Read text by line. Follow the returned action for more lines. Check versions before edits.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_edit_text</div>
                    <div class="tool-desc">Replaces, inserts or deletes text file content, protected by a version lock against overwrites; malformed arguments or a missing write body reject the whole batch, and deleting text requires an explicitly empty body.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_read_bytes</div>
                    <div class="tool-desc">Shows a file's hex bytes in a window; a few safe system-information files can be read too, while special files such as device nodes are refused.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_patch_bytes</div>
                    <div class="tool-desc">Patches file content at integer byte positions with insert, delete and replace; the file version is checked first and the whole batch is left untouched if any patch does not match.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_search_bytes</div>
                    <div class="tool-desc">Searches hex bytes inside a file or an archive entry (after decompression), with multiple patterns, password-protected archives and cross-entry continuation; filter entries with the top-level entryPrefix against the full entry path; a full-range search scans the entire range without truncation; searching the archive itself reminds you to extract first; a permission denial reports PERMISSION_DENIED with recovery guidance instead of a generic scan failure.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_hash_files</div>
                    <div class="tool-desc">Computes fingerprints of files or archive entries for verification; a few safe system-information files are supported, and every failed item explains why.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_compress</div>
                    <div class="tool-desc">Packs files into zip, 7z and similar formats; zip and 7z accept a password to create encrypted archives. Packing a folder keeps the folder name as the prefix, and the response lists the real entry names so nobody has to guess.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_extract</div>
                    <div class="tool-desc">Extracts an archive and takes out the files inside.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_list_archive</div>
                    <div class="tool-desc">Lists an archive's entries without extracting: filter by path prefix, wildcard and file/directory, with paged results; supply the password first for encrypted archives.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-23</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_edit_zip</div>
                    <div class="tool-desc">Edits a zip directly &mdash; add, delete or replace files without extracting and repacking.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_exists</div>
                    <div class="tool-desc">Checks whether a file exists. Missing files in NP’s own private storage are reported as absent. If permissions prevent the check, the result is unknown.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_delete</div>
                    <div class="tool-desc">Deletes a file or folder (confirmation prevents slips, preview mode needs none, and system directories are always refused).</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_output_cleanup</div>
                    <div class="tool-desc">Cleans duplicate old artifacts from the MCP output directory: the newest few of each group are kept and extras removed; your own files and the source APKs of workspaces in use are permanently protected. Preview, then confirm &mdash; never an accidental delete.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-10-06</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_move</div>
                    <div class="tool-desc">Moves or renames a file (the source disappears &mdash; this is a move, not a copy; use a copy tool to keep the original).</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_storage_analyze</div>
                    <div class="tool-desc">Shows folder usage and times the optional recycle-bin scan.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-12-11</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_transfer_create</div>
                    <div class="tool-desc">Creates a file transfer ticket. Downloads support size queries and byte ranges.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-12-11</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_transfer_status</div>
                    <div class="tool-desc">Shows the upload resume offset or the byte count of the latest download request.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-12-11</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_dir_diff</div>
                    <div class="tool-desc">Compares directories and warns when equal-size files were compared by size alone.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-12-11</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_batch_task</div>
                    <div class="tool-desc">Preview batch renames, moves, copies, deletions or time changes before applying.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-12-11</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_session</div>
                    <div class="tool-desc">Open or resume a tab with its token. Full access skips approval for all clients.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>Token authentication follows the global MCP setting. Use start with a URL or attach to the current page. start accepts optional emulation: devicePreset (desktop-1920x1080, iphone-15, ...), viewport{width,height}, deviceScaleFactor, mobile, uaPreset (mobile/desktop/tablet/custom), userAgent, language, timezone and colorScheme. The response reads back the effective cssViewport, screen, dpr, ua and mobile, and start always returns environment. Viewport and UA apply directly; emulated viewports are laid out 1:1 against the CSS size and no longer limited by the panel width (1920x1080 opens directly, oversized views are scaled for display), and requested echoes only this call's explicit fields. Explicit deviceScaleFactor, language, timezone and colorScheme need the WebView devtools (CDP) path and return EMULATION_UNSUPPORTED with the active values when they cannot be applied instead of a silent warning. Preset scale is advisory and exposed as environment.presetScaleAdvisory; pass deviceScaleFactor to require it. environment.screenEmulated tells whether screen followed the emulation and mode is native, density, density+cdp or cdp. If background launch is blocked, tap the notification. Confirm on the phone. By default only the current tab and origin are shared. Stop, switch tabs, leave the browser or idle for five minutes to revoke access; later calls return SESSION_EXPIRED. For BROWSER_FOREGROUND_REQUIRED, bring NP to the foreground and retry. BROWSER_DENIED indicates missing access or a different origin. Wait on BROWSER_BUSY. Refresh on BROWSER_STALE_REF. Verify effects before retrying BROWSER_TIMEOUT or BROWSER_FAILED. start and emulate share one sampling policy: at most 6s (emulated) or 3s (native), never blocking on progress 100, waiting until the document height is stable; environment.sampledEarly marks an early sample. cssViewport is reported at the requested size when inner width and document width both stay within 1px, so 1366 does not read back as 1365. Width/height outside 200..10000 or DPR outside 0.5..5 return VIEWPORT_OUT_OF_RANGE, an invalid UA returns UA_REJECTED, and an unrunnable viewport returns EMULATION_UNSUPPORTED without changing the active values. Optional full browser access in MCP settings or the approval prompt is off by default. When enabled all MCP clients can control signed-in sites without further prompts. Approval timeout returns BROWSER_APPROVAL_TIMEOUT. attach checks permission again and returns environment. documentWidth remains measured and can differ from cssViewport.width by 1px without a warning. closeAll closes tabs opened by this MCP session or its userscripts and returns closedTabs without touching user-opened tabs; release only drops access. attach keeps the current emulation. Use np_browser_emulate with reset=true to return to native rendering. closeAll reports closedTabs and skippedUserTabs, the number of retained non-script tabs, without URLs. retrySameArguments=false means avoid automatic replay. For BROWSER_DENIED check approval. For BROWSER_NOT_READY check status, then wait if attached or start otherwise. SESSION_EXPIRED after five idle minutes requires a new start. Correct invalid values for VIEWPORT_OUT_OF_RANGE or UA_REJECTED. For EMULATION_UNSUPPORTED check active and cdpFailureReason and drop unsupported fields.</details>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_tabs</div>
                    <div class="tool-desc">Check the authorized site, loading progress, viewport and screen size.</div>
                    <span class="tool-tag">Read</span>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_emulate</div>
                    <div class="tool-desc">Simulate a device, language, time zone or theme in this tab, or restore its display.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>Switches the rendering environment without reopening the tab. Parameters match session.start emulation and may be passed flat: viewport{width,height}, deviceScaleFactor, mobile, uaPreset (mobile/desktop/tablet/custom), userAgent, language, timezone, colorScheme, devicePreset. The response returns requested, the effective environment and warnings; a page viewport meta overriding the width appears in warnings, and requested contains only this call's explicit fields. Explicit deviceScaleFactor, language, timezone and colorScheme need the WebView devtools (CDP) path and return EMULATION_UNSUPPORTED with the active values when they cannot be applied; preset scale is advisory and exposed as environment.presetScaleAdvisory. Warnings are returned once by the call that produced them and never repeated on later calls. Width/height outside 200..10000 or DPR outside 0.5..5 return VIEWPORT_OUT_OF_RANGE and are never silently clamped. An invalid UA returns UA_REJECTED. language sends Accept-Language on the initial request and checks navigator.language. timezoneApplied and screenEmulated reflect actual values. renderingScale and panelClamped describe preview scaling. overflowX flags document width exceeding the smaller of requested and measured viewport widths by more than 1px. New presets include mobile-320x568, mobile-390x844, mobile-430x932, tablet-1024x768, desktop-1440x900 and desktop-1536x864. CDP reapplies the requested viewport so wide elements can overflow a narrow page. Check cssViewport for the actual size and use documentWidth and overflowX to detect overflow. The environment.dpr value is rounded to four decimal places.</details>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_upload</div>
                    <div class="tool-desc">Select files or a folder for a web form. Check the site first.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>Choose a file input or its label in a fresh snapshot. Full snapshots include hidden file inputs. Select 1–100 files or one folder including hidden files, up to 1,000 files, 16 levels and 32 MiB total. Approve paths outside the MCP root on the phone. The page may send files immediately. Check site feedback for receipt. For BROWSER_UPLOAD_FAILED check paths, types, size and multiple selection.</details>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_download</div>
                    <div class="tool-desc">Save a link or use a download button with the current login. Track progress in Downloads.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>Use a file URL or a link or button in a fresh snapshot. HTTP downloads return a task ID and planned path. Check Downloads for the final name. Same-origin Blobs up to 8 MiB return the saved path directly. On BROWSER_DOWNLOAD_FAILED or timeout check the queue and folder before retrying.</details>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_script</div>
                    <div class="tool-desc">Write, check, test and manage userscripts. Run only code you trust.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>Start with a template or list. Check validates syntax and metadata. A test runs once on the live page without installing. Review scripts with privileged grants or dependencies before installing, then reload a normal tab. Approve source reads, tests and changes on your phone. For BROWSER_SCRIPT_FAILED check syntax, grants, duplicate names and the current revision.</details>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_sweep</div>
                    <div class="tool-desc">Check for horizontal overflow at several screen sizes, with optional previews.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>Approve the tab and wait for it to load. By default the scan checks eight sizes from 320×568 through 1920×1080. Supply viewports as 1–8 {width,height} objects with integer sides of 200–4096 and at most 8400000 pixels each. uaPreset accepts mobile, desktop, tablet and the default auto (mobile below 768px, desktop otherwise). Temporary views reload the approved URL in order, share site storage and leave the original tab and its emulation in place. Only scan pages safe to reload. Cross-origin navigation stops the scan. failedIndex starts at zero. Allow 30 seconds and use fewer sizes for slow sites. results contains measured viewports, document sizes and overflowX in input order. issues flags overflow, early samples and viewport mismatches. Images are off by default. screenshots=true adds ordered JPEG previews up to 640px per side. imageIndex counts images from zero. Previews may contain personal data.</details>
                    <span class="tool-birth">2026-12-14</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_navigate</div>
                    <div class="tool-desc">Open, reload, stop or close the current tab. Changing sites requires full access.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>Run calls sequentially. Cross-origin open requires full access. Wait for ready after navigation before calling emulate. If approval has expired, check session status and attach to the visible target tab for fresh approval.</details>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_snapshot</div>
                    <div class="tool-desc">Read text, control IDs and display settings. Optionally include offscreen content.</div>
                    <span class="tool-tag">Read</span>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_action</div>
                    <div class="tool-desc">Click, fill, select or scroll. Obscured labels are checked once more before clicking.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>Click controls or labels, fill, select by value or unique label, or scroll. BROWSER_NOT_ACTIONABLE indicates a blocked action, BROWSER_INVALID_OPTION an invalid choice.</details>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_wait</div>
                    <div class="tool-desc">Wait for the page to load or for case-sensitive text to appear or vanish.</div>
                    <span class="tool-tag">Read</span>
                    <details><summary>Usage and errors</summary>Ready waits for 100% progress and completion of the current document. For dynamic pages wait for case-sensitive text. Snapshot and extract retry empty results briefly and report BROWSER_NOT_READY on loading timeout.</details>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_screenshot</div>
                    <div class="tool-desc">Capture a page or region and adjust image quality. Screenshots may contain personal data.</div>
                    <span class="tool-tag">Read</span>
                    <details><summary>Usage and errors</summary>A native session without arguments keeps the legacy 1280px longest-side scaling and reports legacyScale. Emulated sessions default to device pixels. Pass scale=pixel to skip legacy scaling or scale=css for CSS pixels. fullPage captures the document height. region crops {x,y,width,height} in CSS pixels. format accepts png or jpeg and quality accepts 1–100. Optional integers maxSide (1–8192, default 4096) and maxPixels (1–8400000, default 8400000) set the longest side and total output pixel limits. For tall full-page images, use maxSide=8192 to retain more detail. The layout limit stays at 4096. If a limit requires shrinking the image, scaleFactor decreases and a pixel-clamped warning is returned. The response includes the rounded pixel dimensions (at least one pixel per side), css, dpr, scaleFactor, fullPage, format and capturedAt. Full-page and offscreen captures require WebView DevTools (CDP) and return EMULATION_UNSUPPORTED if unavailable. Visible regions can fall back to local bitmap cropping. CDP splits high-DPR, full-page and offscreen captures into up to 32 tiles based on output pixels. Dynamic content may change between tiles. Reduce the region if the tile limit is exceeded.</details>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_inspect</div>
                    <div class="tool-desc">Check an element’s position, size, font and color alongside page display settings.</div>
                    <span class="tool-tag">Read</span>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_console</div>
                    <div class="tool-desc">Read recent warnings and errors since approval. Logs may contain private data.</div>
                    <span class="tool-tag">Read</span>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_network</div>
                    <div class="tool-desc">Check recent resource paths, timings and status codes. Some requests may be missing.</div>
                    <span class="tool-tag">Read</span>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_extract</div>
                    <div class="tool-desc">Read up to 8000 characters of page text.</div>
                    <span class="tool-tag">Read</span>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_download_add</div>
                    <div class="tool-desc">Adds HTTP, HLS or DASH links to the download queue in batches, with referer and headers; HLS quality can be capped; downloads run in the background &mdash; check progress with the list tool.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-11-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_download_list</div>
                    <div class="tool-desc">Shows queued and finished downloads with progress, byte progress, speed, state, category and merge status; read-only.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-11-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_download_control</div>
                    <div class="tool-desc">Controls one download: pause, resume, retry, move to top, delete, or verify a file with SHA-256; deleting the file requires explicit confirmation.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-11-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_write_file</div>
                    <div class="tool-desc">Saves text as a phone file, UTF-8 by default (legacy encodings must still be named); overwriting an existing file needs explicit confirmation, and system-protected directories are refused.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_append</div>
                    <div class="tool-desc">Appends to the end of a file without touching existing content; multi-line content can be passed as a contentChunks array so newlines are not mangled by the client; UTF-8 by default (legacy encodings must still be named).</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_write_file_from</div>
                    <div class="tool-desc">Transfers a file from your computer to the phone &mdash; the tool for images, archives and other large files.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_execute_shell</div>
                    <div class="tool-desc">Runs device shell commands. For Git, Bash or BusyBox, use np_termex_run.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_python_run</div>
                    <div class="tool-desc">Run Python scripts with your approval. The extension uses Python 3.11 on 32-bit systems and 3.13 on 64-bit systems.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>Install or update the extension in terminal settings. If it is missing and notifications are enabled, tap the notification for setup. Use async=true for long tasks and np_verify_status to check or cancel them.</details>
                    <span class="tool-birth">2026-12-12</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_ffmpeg_run</div>
                    <div class="tool-desc">Process audio, video and animated images with the terminal’s FFmpeg extension after approval.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>Pass each argument separately. Paths with spaces need no extra quotes. Install or update the extension in terminal settings. If it is missing and notifications are enabled, tap the notification for setup. Use async=true for long tasks and np_verify_status to check or cancel them.</details>
                    <span class="tool-birth">2026-12-18</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_termex_run</div>
                    <div class="tool-desc">Run Bash, BusyBox or Git with approval. Git uses one saved account for an identified HTTPS target, preferring the repository account. Update TermEx if Git is missing.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>Keep passwords and tokens out of arguments. Git can reuse host credentials saved securely in the repository form.</details>
                    <span class="tool-birth">2026-12-19</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_terminal_plugin_list</div>
                    <div class="tool-desc">List installed terminal plugin commands, versions and MCP permissions.</div>
                    <span class="tool-tag">Read-only</span>
                    <details><summary>Usage and errors</summary>The list includes disabled commands. Check packageName, available and mcpAuthorized. Enable a trusted plugin in Plugin center, then check MCP for each command in its details. Local terminal access is separate. Grant access again after updates or reinstallation.</details>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_terminal_plugin_run</div>
                    <div class="tool-desc">Run a command such as node or npm with separate MCP approval and your confirmation.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>Choose an available command from np_terminal_plugin_list. Review arguments, input and working directory before approval. To check the Node.js version, use <code>{"command":"node","args":["--version"],"confirm":true}</code>. Commands use the plugin’s permissions. For TERMINAL_PLUGIN_CWD_DENIED, check that the plugin supports and can access the working directory.</details>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_linux_run</div>
                    <div class="tool-desc">Confirm a command to run in a chosen Linux distribution or a running Docker VM.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>Check np_linux_distros for available environments. Omitting environment always selects alpine regardless of terminal preferences. Start the VM before selecting docker. For LINUX_BUSY, check np_linux_vm_status.</details>
                    <span class="tool-birth">2026-12-21</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_linux_distros</div>
                    <div class="tool-desc">Check installed Linux versions and availability without starting a distribution.</div>
                    <span class="tool-tag">Read-only</span>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_linux_sources</div>
                    <div class="tool-desc">View Linux sources and progress or Docker Hub mirrors without contacting mirrors.</div>
                    <span class="tool-tag">Read-only</span>
                    <details><summary>Usage and errors</summary>Set environment to the target, such as ubuntu or docker. Save the returned targetVersion. If you see STALE_TARGET_VERSION, query again and review the changes.</details>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_linux_manage</div>
                    <div class="tool-desc">With approval, test or change download sources and Docker Hub mirrors, or install, resume, reinstall or remove a distribution.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>Use a request id. Read np_linux_sources and reuse the same environment and latest targetVersion. Set confirm=true only after approving the action, network access and storage changes.<br>probe uses the first valid response. configure saves the source settings. Docker supports only these two actions and requires a running VM with Linux extension 0.3.4 or later. Restart the VM after updating.<br>Use install to install or resume an optional distribution. reinstall and uninstall erase its data and require separate approval with confirmDeletion=true. Check the returned jobId with np_verify_status and verify result.ok=true.</details>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_linux_vm_status</div>
                    <div class="tool-desc">Check Docker VM state and see which Linux environment is running a command.</div>
                    <span class="tool-tag">Read-only</span>
                    <span class="tool-birth">2026-12-22</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_list_installed_apps</div>
                    <div class="tool-desc">Lists the apps installed on the phone with search and time or size sorting; use it to see what is installed or to look up one app.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-9">
                <div class="tool-group-title">Helper tools<small>Page continuations and on-demand docs</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_continue</div>
                    <div class="tool-desc">Reads the next page of a previous search, list or local-file paging result; copy the cursor from the previous page's nextActions verbatim and never edit it by hand.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_help</div>
                    <div class="tool-desc">Lets the AI look up a tool's full description and topic guides on demand; error codes can be looked up for the official handling advice.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_get_time_info</div>
                    <div class="tool-desc">Returns the phone's current time, date and time zone for scheduling device tasks; for the computer's time, use the host clock.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-30</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_get_session_stats</div>
                    <div class="tool-desc">Counts calls, elapsed time and the slowest calls for a phase-by-phase review; the workspace ledger survives restarts, background job time is listed separately, and the call span and cumulative time are shown apart. Local-file calls without a workspace are disclosed separately; time-window queries no longer report an easily misread coverage rate but two absolute numbers &mdash; calls attributed to the window and process-level calls in this pool (the local pool has no per-call timestamps) &mdash; and the local-call semantics note is kept even in compact mode.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-08</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-10">
                <div class="tool-group-title">Remote servers (SSH/SFTP)<small>Off by default; enable in Tool groups</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_remote_profiles</div>
                    <div class="tool-desc">Lists saved SFTP storages and SSH terminal profiles (read-only, never showing passwords or private keys) with usable ids (sftp:... or ssh:...), host, port, username, auth method and whether a host-key trust record exists. On the first connection to a host, MCP trusts and records its key fingerprint automatically (TOFU); a later key change is rejected.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-12-19</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_ssh_exec</div>
                    <div class="tool-desc">Run SSH commands and check the effective limits. Approve deletions on your phone.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>Synchronous commands run for up to 50 seconds. Use async=true for up to 10 minutes. Query np_verify_status with jobId and reuse stdoutOffset and stderrOffset to continue reading output.</details>
                        <span class="tool-birth">2026-12-19</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_sftp_delete</div>
                    <div class="tool-desc">Review paths and item counts on your phone. After cancellation, check deleted paths.</div>
                    <span class="tool-tag destructive">Write</span>
                    <details><summary>Usage and errors</summary>dryRun checks the request offline. Review the scope before setting confirm=true. Open NP on the phone and confirm within 90 seconds of the preview appearing. Cancelling cannot restore files already deleted.</details>
                        <span class="tool-birth">2026-12-26</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_sftp</div>
                    <div class="tool-desc">List directories, inspect metadata and read files over read-only SFTP. Relative paths start at the profile’s initial directory or the login directory if unset. Read 1–524288 bytes (default 65536). NUL or invalid UTF-8 triggers Base64. Use encoding=base64 to force it. Check encoding and truncated in the result. SSH host key rules apply. Reads accept only regular files or links to them. Pipes, sockets and devices are rejected. Start at byte offset and pass nextOffset as offset while truncated is true. For binary files request encoding=base64 and decode each page before joining. Virtual file size may be a lower bound. Directory listings default to 200 entries, clamp the limit to 1–1000 and return limitApplied and clamped.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-12-19</span>
                </div>
                    </div>
                </div>
            </div>
        </div>
