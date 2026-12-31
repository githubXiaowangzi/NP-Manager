# NP Manager User Manual

- Version v3.2.27
- Updated on 2026-12-31
- Android 5.0 or later

This guide shows you where to find each feature, how to use it and what to check along the way. Advanced features such as obfuscation, app protection and signature verification testing are listed for reference only. Make sure you have permission to modify the app and follow local laws and the app’s license terms.

## Ask an AI assistant about this manual

Download this file and attach it to a chat with an AI assistant that can read files, such as Doubao, DeepSeek or ChatGPT. Ask a question in your own words.

- “Can I give a folder a nickname in NP Manager? How?”
- “How do I transfer files from my phone to my computer?”
- “Why won’t my edited APK install?”

The assistant can use the manual to find menus and steps. For details beyond this guide, check the app itself.

Try this prompt.

> Read the attached NP Manager User Manual and use only the manual to answer my question. Where do I go and what steps should I follow to …?

## 1. Quick start

### 1.1 Main screen

NP Manager opens with two file panes side by side.

- Tap either file list to make that pane active.
- Use the top toolbar to change paths, search, sort, select all, show hidden files, filter, add bookmarks, go home or open Settings. The Tasks menu appears while jobs are running.
- Tap the top-left menu button to open the sidebar with Local, Network, Bookmarks, Tools and Global sections.
- Selecting files brings up the action bar at the bottom.
- Use **Feature search** in the sidebar to find tools, settings and file actions. For **Storage cleanup**, select a folder and start the analysis. Cleanup opens when the scan finishes.

### 1.2 File access methods

Choose the access method in Settings.

- Normal mode uses standard Android permissions for shared storage.
- Root. Open Settings → Request root access and grant permission to access system directories and other apps’ data.
- Shizuku. Enable Settings → Use Shizuku to access files on a device with Shizuku installed and running. Root is optional.
- SAF. For restricted folders such as Android/data and Android/obb, follow the prompts to grant access in the system file picker.

Accessible folders vary by Android version, vendor firmware and permissions.

### 1.3 Opening files

Tap a file to open the built-in viewer or editor for its type. Tapping an APK first opens the app information window.

Long-press a file or folder for Copy, Move, Rename, Delete, Compress, Properties, Share, Tools and other actions.

In **Open with → Manage**, check the built-in actions you want to see and drag the handles to reorder them. Under **Tab order**, put your preferred tab first to open it by default.

### 1.4 Selecting multiple files

- Swipe across a row to select or deselect it. Swipe across one row and then another to select the whole range.
- With a selection active, tap other rows to toggle them.
- Select all in the top menu selects the entire list.
- Use the bottom bar to copy, move or delete the selection.

## 2. File management

### 2.1 Browsing folders

In multiple-choice dialogs with both actions, Select all checks every item on the first tap. Invert selection then swaps checked and unchecked items.

- Tap a folder to enter it or press Back to go up one level. Tap the path at the top to jump to a different path.
- Choose Set as home in the top menu to start here next time.
- Keep frequently used folders in Bookmarks in the sidebar. Long-press a bookmark to rename or remove it. Enable Show bookmarks in the sidebar under Settings → Appearance settings, then tap Bookmarks in the sidebar to expand or collapse the list. Swipe up from the bottom toolbar to open the complete bookmarks panel.
- Use the full bookmarks panel to search by name, create groups or move several bookmarks together. Moving bookmarks between groups leaves the files in place.

### 2.2 Copying and moving

1. Select files or folders in one pane.
2. Long-press the selection and choose Copy or Move.
3. The destination is the folder open in the opposite pane. The arrow on the button points toward it.
4. Between local and network locations, the same actions may be labeled Download, Upload or Transfer.

- You can usually copy or extract archive entries. Moving them directly is generally unavailable.
- Android restricts writes to Android/data and Android/obb. Grant access first or use Root or Shizuku if needed.

**Collect files across folders.** Long-press a file or select several and choose **Add to basket**. You can also hold the rightmost selection button at the bottom and drag it to the path bar. Go to the destination, open **File basket** in the sidebar and select items to copy, move or share. Removing an entry keeps the original file.

**Undo an operation.** Open **File history** in the top-right menu. Tap an entry marked **Undo**, check the paths and confirm. Undo stops if the original path is occupied or the file has changed or cannot be verified. Clearing history only removes records.

### 2.3 Renaming one or more files

- Long-press a file and choose Rename.
- With several files selected, the same command opens batch rename.
- If renaming fails, check for invalid characters, duplicate names in the folder and missing write access.

- To remove a prefix, enable regular expressions, find `^IMG_` and leave the replacement empty. Check for duplicate names in the preview. Copy the preview or reuse the full rule set from history.

### 2.4 Deleting files and using the Recycle Bin

- Long-press a file and tap Delete. If the Recycle Bin is enabled, choose Move to Recycle Bin in the confirmation dialog.
- Open Sidebar → Tools → Recycle Bin. In Settings you can also display it in the two-pane file list.
- Select a file in the bin and tap Restore to return it to its original path.
- Browse by deletion time, clear selected items or empty the bin.
- Under Settings → Recycle Bin, enable the bin, set it as the default, configure deletion warnings, set how many days to keep files and choose a display mode.

When the bin is off, the deletion dialog no longer offers Move to Recycle Bin. If restoring fails, check for a name conflict or missing write access at the original location.

### 2.5 Creating and extracting archives

**Create an archive**

1. Long-press a file or folder and tap Compress.
2. In Create archive, set the name, format, compression level, password and volume size as needed.
3. To encrypt file names, choose 7z and enter a password.
4. Optionally delete the originals after compression or save the archive to the other pane’s folder.

**Extract or browse**

- Long-press the archive, choose Extract to… and select a destination.
- Choose Browse archive from the same menu to explore it like a folder.
- Images have thumbnails. Very large or undecodable images show a file type icon instead.
- Keep all volumes of a split archive together. If a ZIP or APK lacks a central directory or end record, try Repair archive on a copy. Check each recovered entry. Damaged data may be lost.
- Sorting by size uses the total size of the files in each folder.
- Supported formats include ZIP, 7Z, TAR variants, GZ, BZ2, XZ, ZSTD (`.zst`, `.tar.zst`), LZ4 (`.lz4`, `.tar.lz4`) and RAR. Available operations depend on the format and condition of the archive.
- Open an ISO (ISO 9660 or Joliet) or CAB file, or choose the archive browser under Open with. You can browse folders, open entries and extract files. The archive is read-only. Files opened or shared from other apps are cached first, up to 256 MiB. Open larger images directly from the NP file list.
- If NP cannot read the working copy of a nested archive entry, check the displayed path and retry. Cancel stops the current action and keeps the working copy. Discard removes the changes. Save important edits to a regular folder.
- Saving changes inside an archive or APK also updates the container’s modification time.

### 2.6 Search

Open **Search** from the top menu. In local folders, results appear as you type a filename. Search the current folder tree, just this level or all internal storage. Filter or sort the results, or long-press an item for actions.

- Search names by one or more keywords. Require all keywords or accept any match.
- Search for text inside files.
- Use regular expressions, set size limits or exclude folders.
- Jump from a result to its location.
- Results appear in a dialog by default. Choose Main list in the search window to show them in the active pane. Long-press actions then depend on what that pane supports.

Searching contents reads the files and can take much longer in large folders.

**Reuse a search.** Choose **Advanced**, combine filters such as images and the last 7 days, then tap **Save as smart folder**. Opening it from **Smart folders** in the sidebar runs the search again. Deleting it removes only the rule. Saving is unavailable inside archives, on network storage and in folders granted through Android’s file picker.

In **Smart folders → Local filename index**, select frequently searched folders and a storage limit. The index caches local names and types during searches. Clearing it also turns it off.

### 2.7 Sorting, filtering and hidden files

- In the top menu, choose Sort by name, size, time or type. Select Applies only to this folder to remember the order and reverse setting here. Other folders keep each pane’s default order. Reopen the sort menu and clear the override to reset it.
- Inside archives, folder size includes all files within the folder.
- Choose **Filter** in the top menu and enter part of a filename or an extension such as `.pdf`. Both panes in the same window share the filter. The file picker uses its own filter, so cancelling it leaves the main window unchanged. Clear the filter field to show the full list.
- Toggle Hidden files in the top menu to show or hide names beginning with a dot. The file and folder counts at the top of the folder refresh when you toggle it.
- Hold a file or folder and choose Tools → Hide in NP. NP omits the path from file lists and searches. Its name and contents stay intact and other apps can still access it. To restore one or more items, select them under Settings → Appearance settings → Items hidden in NP. The Hidden files toggle only controls names starting with a dot.

### 2.8 Folder aliases

An alias changes only the displayed name. The real name and path stay the same.

1. Enable Settings → Appearance settings → Show folder aliases.
2. Return to the file list and long-press a local folder.
3. Choose Tools → Set folder alias.
4. Enter a name and confirm. Leave it blank or tap Clear to restore the preset or actual name.

- Aliases apply only to local folders. Network locations and archive entries are excluded.
- Display names must be unique within a folder.
- You can save aliases while display is off. NP Manager will ask whether to show them now.
- Aliases live in app settings. Clearing app data or uninstalling NP Manager removes them.

### 2.9 Folder badges

1. Enable Settings → Appearance settings → Show custom folder badges.
2. Long-press a folder and choose Tools → Set folder badge.
3. Use a built-in icon, an installed app’s icon or a local image, or remove the custom badge.

### 2.10 Properties and permissions

In Root or Shizuku mode, the change action depends on the path and owner. Check the values read back after applying changes.

Long-press a file and choose Properties.

- View the name, full folder path, size and times. Long-press the name or folder to copy the full absolute path.
- For folders and multiple selections, NP Manager counts files and folders recursively. Large trees may take time.
- View read, write and execute permissions, owner and group. Changing them on ordinary local folders requires Root or Shizuku. Android simulates permissions on shared storage such as /storage/emulated, so those values are read-only.
- Owner and group lists show names and numeric IDs. SFTP supports viewing and editing these values, subject to server permissions for `chown`.
- APKs and archive entries may show extra details such as resource IDs.
- Tap a symbolic link’s target to go there. Back returns from a linked folder to the original folder.

If a file will not open, long-press it and choose **Properties → More → File access and diagnostics**. Check the access method and read test. Follow the prompts to renew access or check archive volumes. Writing and deletion can require separate permissions.

### 2.11 Network storage

Saving a connection skips the extra login check. Open a folder to verify access. FTP and FTPS negotiate UTF-8 after login to display Chinese paths correctly on servers such as IIS.

Open Sidebar → Network → Add storage. Choose FTP, FTPS, SFTP, SMB, WebDAV, local storage via Android’s SAF file picker, or object storage for S3-compatible services.

Enter the server address, port, username, password and path as prompted. FTPS also offers a certificate verification setting. Save the connection to browse, download, upload, rename and delete files from the network list.

**Object storage.** In Add storage, choose Object storage. Providers are AWS S3 (generic), Alibaba Cloud OSS, Tencent Cloud COS, Huawei Cloud OBS, Qiniu Kodo and Cloudflare R2. Use the key fields shown for the selected provider and toggle their visibility as needed; switching providers changes the credential labels. For supported providers, tap the magnifier beside Bucket to list buckets and fill in the name and endpoint. Bucket lookup requires account-level listing permission; for Cloudflare R2, enter the account’s S3 API endpoint first. With bucket-scoped credentials, enter the connection manually. Endpoints use HTTPS unless you explicitly write `http://`. Advanced options set the signing region, path-style access (puts the bucket name in the URL path), a custom download domain bound to the bucket for public reads, and an HTTP proxy such as `192.168.1.100:8973`. Before saving, Test checks whether the initial path can be listed, or the bucket root when left blank. Provider permissions and charges for requests and data transfer still apply.

The Add storage window also lets you group connections, import settings from a file and export all connections for migration.

WebDAV requires a server that provides this protocol. Baidu Netdisk and Alibaba Cloud Drive lack official standard WebDAV endpoints. To access them, deploy a compatible third-party gateway yourself. NP Manager does not include or host one.

Connection credentials stay in private app storage on your device. Normal use does not send them to the developer. Exported settings may contain credentials, so keep them safe.

- For SFTP, tap More beside a connection → Open SSH to use its address and credentials in the built-in terminal. When adding or editing SFTP, you can also save it to the terminal’s SSH profiles.
- SFTP Properties loads permissions in the background and lets you edit permissions, owner and group.
- In a network folder, choose Add bookmark from the top menu. Open it from Bookmarks in the sidebar. Network bookmarks have a network icon and support renaming, removal, copying paths and creating shortcuts.

### 2.12 Accessing Android/data and Android/obb

When prompted for access on your first visit, choose an available method.

1. Grant access to the root of Android/data or Android/obb in the system file picker.
2. Use Shizuku or Root.
3. For an authorized app with the NP file provider added, use Add storage → Local storage to grant access to its data.

Restrictions vary by Android version. Renew the grant if a previously authorized folder becomes inaccessible.

### 2.13 LAN transfer

Open Sidebar → Tools → LAN transfer to find devices on the same local network and exchange files.

- Long-press a file → Send to device and select the recipient.
- Paste and send clipboard text, up to 1 MiB per message. The recipient can copy it or save it as TXT.
- The recipient must accept the transfer. Progress is shown during the transfer.
- Enable Save directly to the receive folder in LAN transfer settings to skip the NP-xxx subfolder. Duplicate names get (1), (2) and so on, leaving existing files intact. After receiving, use Locate to find the first file saved.
- You can also use the FTP or HTTP service to access phone files from a computer.

### 2.14 Other file tools

Long-press a file and open Tools.

- Encrypt or decrypt files.
- Split or merge files.
- Create symbolic links here or in the New dialog. Root, Shizuku and SFTP folders are supported.
- Add or remove NP protection.
- Add a home screen shortcut to a file or folder. For files, choose an action as described in section 2.17.
- Compress, convert or strip metadata from one image. Select several to open batch processing in Image tools. These options appear only under Tools.
- Long-press a `.sh` file to run it, optionally with Root. Script shortcuts can exit automatically. In the run dialog’s settings, choose Check syntax now or enable checking before execution. The check reads the script without running it and flags syntax errors, CRLF, BOM and mismatches between the declared and actual interpreter.
- Run Python from the local terminal with `python "path to script"` (section 5.10).
- Export a file list.
- Set a folder alias or badge.

**Folder comparison.** Select two folders in one pane or one in each. Long-press and choose **Folder comparison**. Compare local, network or archive folders recursively. Enable content checks for files with matching names or export a difference report. Select differences, tap **Sync**, choose a direction and review the destination, replacements and skipped items.

**Permanent deletion.** Both folders must be ordinary local folders. Select files present on only one side. Open the top-right menu, choose **Delete permanently** and select the side to clean up. Review the list, tap **Verify file contents** and confirm after verification. This bypasses the recycle bin and cannot be undone.

**Git repositories**. Long-press one local folder → Tools → Git, or use the top menu (turn it off with Show Git in the top menu under Settings → Appearance settings). Supports cloning HTTPS repositories (for private ones enter a token or password in the “Token or password” field; the eye icon at the end of the field toggles plain-text display; the folder name is optional and defaults to the repository name without the .git suffix, and if the target already exists the error is shown in the field and the dialog stays open so you can rename it), pulling, and committing selected files and pushing. The commit form has a “Push to remote after committing” option; if the branch is not published yet you are asked whether to publish and push (setting upstream). Choosing Push from the Git menu also asks to publish and push when the current branch has no upstream. Tap or long-press a branch in the branch list to switch, create a branch from it, merge it into the current branch, publish / push it to the remote, or delete the local branch; the “Delete branch” button at the bottom lets you delete a local or remote branch (the current branch cannot be deleted; unmerged local branches require a second confirmation for force deletion), and “New branch” lets you pick a local or remote branch as the source with a filterable picker. On a merge conflict the merge is aborted automatically and a dialog lists the conflicting files so you can resolve the differences manually; diverged pulls and rejected pushes show clear messages. In History and version comparison you can view commits, tap a commit for its details (subject, body, author, email, date, short hash and changed files), and compare two versions as text; file lists in Changes, commit details and version comparison are colored by status (modified green, added/untracked blue, deleted red, renamed/copied purple, conflicted orange-red) and can be browsed as a directory tree or a list. Author details are no longer stored in app settings; they are written to Git configuration: by default into the current repository’s .git/config, and the commit form or the first merge without an identity opens a setup dialog; checking “Also save to global config (shared by all repositories)” additionally writes to the global config (the terminal home .gitconfig), so the app UI, terminal and APK MCP Git commits/merges share the same configuration (repository config takes precedence over global). Host credentials (username and token/password) are still kept in the system secure storage and never written into the repository: enter the username and token or password in the Clone/Pull/Push form and check “Securely save this host’s username and token/password”; credentials are stored per host (including port) in the system secure storage, reused automatically by Git actions in the app and by Git commands run through APK MCP (`np_termex_run`), and sent only over HTTPS to the matching host and port as a temporary request header without being written into the repository, arguments or output. Unchecking the option on a later operation clears that host’s saved credentials. On authentication failure the dialog asks you to enter the username and token or password and check the save option; update it if expired or lacking permission, then try again; publishing or deleting a remote branch also prompts for credentials in place on authentication failure. Only local folders NP Manager can read and write directly are supported, and the HTTPS URL cannot contain a user name, query or fragment. Requires the TermEx extension pack with Git; update it under Settings → Plugin center if missing.

Open Repository overview to see the branch, upstream, latest commit and changes. Tap a file for its diff. Use the plus and minus buttons to stage and unstage. Partially staged files appear in both groups. Compare before committing. Working tree commits the full working copies of selected files. Commit staged changes includes the entire index, even files you did not select.

Rollback backs up selected files, including new ones, to the local Git stash by default. If sensitive files should stay out of Git’s object database, disable the backup or cancel. To recover, open the stash history, select the NP Manager rollback entry and choose Apply and restore staging. To forget credentials, open More → Saved Git accounts. HTTP in the app allows anonymous access only.

Long-press a local file in a repository and choose Tools → Git, or save the file in the text editor and open Git there. Review working and staged changes separately, stage files or hunks, view history and blame. Archive entries, network copies and third-party content are excluded.

Choose More → Interactive rebase on a commit to use it as the base. Tap later commits to move them or choose pick, squash, fixup or drop. This requires a clean worktree and 1 to 100 linear commits absent from local remote-tracking branches. Fetch and check publication status first. A backup branch under np-backup/ is created before rewriting. Continue or abort from conflict resolution.

In-app SSH accepts ssh://user@host:port/path and user@host:org/repo.git. Save one matching SSH account in Terminal and verify its host key first. The device needs system toybox nc -U. Keep SSH secrets out of the HTTPS form. More → Submodules shows gitlinks, opens checked-out repositories and stages updated gitlinks. Git LFS pointers checks standard staged pointers and verifies size and SHA-256 in the default local cache. The UI does not fetch submodules or transfer LFS objects.

Select Only for this repository in an HTTPS form to use a separate account for this URL. Repository credentials take priority over those for the same host and port. Check the username after switching scope. After stopping a transfer, check the folder and remote branch before retrying. A push may already have arrived.

Open More → Resolve conflicts, choose a file and select Resolve by block. For UTF-8 text up to 256 KiB, choose either side, keep both or edit manually. A common base is available with diff3 markers. Save and stage, then continue the operation. In Reflog and commit recovery, create a branch at an earlier commit without moving the current branch or replacing local changes.

**Stage a Git commit.** In a local folder, choose **Git → Initialize repository**. Existing files stay uncommitted. In **Changes**, long-press a file and choose **Stage** or **Stage by hunk or line**. Review the selection, then choose **Commit staged changes** in Git. **Unstage** keeps your edits. Rolling back discards uncommitted edits. Use **Stashes** to set work aside and **Remotes** to add or change remote URLs.

**File assistant.** In shared storage, tap the path bar → **File assistant** to work with visible files in the current folder only. Alternatively, select files and long-press → **Tools → File assistant**. All operations run on the device. The folder or selection can contain up to 5,000 entries.

- **Find files and duplicates.** Search by size or compare file contents. Duplicate searches have no total size limit and only list matches. To choose which copies to keep or remove, see Storage cleanup in section 5.4.
- **Add prefixes or recycle files.** Add filename prefixes in bulk or move `.bak` and `.tmp` files to the recycle bin. Each operation can cover up to 500 files totaling at most 64 MiB. Preview the list, select files and confirm. Changes require the file management and editing group in MCP settings. Recycling also requires the recycle bin.
- **Grouping and naming.** Preview file groups uses headers or extensions and leaves files in place. Rename using metadata can use APK names and versions, JPEG capture dates or Markdown headings. Review the proposed names before confirming.

**Built-in analysis tools.** Find these actions in Feature search and follow the file selection prompts. Basic analysis works without plugins. Extract archived files first.

- **Identify file type** checks one or more file headers for extension mismatches. A ZIP header alone does not establish the subtype.
- **Extract exceptions** reads up to the first 8 MiB of one UTF-8 Java or Android log, skipping oversized lines and invalid text.
- **APK size analysis** shows the breakdown of one local APK or compares entry sizes and compression in two APKs. ZIP metadata does not verify content or signatures.

**Location check before sharing.** NP checks JPEG headers among the first 100 items. Continuing sends the originals. If GPS fields are found, cancel, remove location data in the image editor and share the exported copy.

### 2.15 Background tasks

Copying, moving, transfers, compression, extraction, APK obfuscation and protection show a progress window. Tap Hide on the right of its title bar to keep working in both panes while the task runs.

- Open Tasks in the top menu to list running jobs and reopen a progress window.
- The notification shows the task count and, for transfers, progress and speed. Tap it to open the list.
- Tasks continue when you switch apps. Wait for them to finish before exiting NP Manager to avoid interrupted writes.
- Tap Stop in the progress window for copy, move, compression, extraction, adding to archives, batch deletion or moving to the bin. Reopen hidden jobs from Tasks first.
- Hide keeps the task running. Stop leaves completed changes in place. Wait for the task to end and check both folders before retrying. When moving to a bin on another volume, NP Manager keeps the source if it changes during copying.
- The downloader has its own pause and queue controls. NP Manager tries to keep jobs running with the screen off, subject to system background limits.

### 2.16 SD cards and USB drives

After Android mounts a removable drive, it appears in the sidebar, even if read-only. This may take a few seconds.

- Tap a volume to open its root. The sidebar shows used and total space.
- On first access or write, grant permission in the system picker. Choose the volume root or a writable folder. If Android blocks the root, choose an accessible subfolder.
- Connecting or removing drives refreshes the list. Other mounted drives stay visible and Shizuku access stays enabled.
- Return to a local folder before removing a drive.
- Use Android settings or a computer for formatting, partitioning or manual mounting and unmounting. NP Manager has no such controls.

### 2.17 Opening files from the home screen

1. Long-press one file → Tools → Create shortcut. Extract archived files first.
2. Under Action, choose Show in folder or Text editor. Depending on the type, you can also play music or video, open PDF and other documents in the document reader, read TXT or EPUB in the e-book reader or run a local script.
3. Set a name and icon, then follow the system prompts. Choose an icon from the built-in library, gallery, system file manager or built-in picker. SVG is supported.

For example, choose the e-book reader for a novel’s shortcut and keep TXT files opening in the editor from the file list. The action applies only to this shortcut.

Recreate the shortcut after moving or renaming the file. Network files need the saved connection. Shortcuts cannot run remote scripts directly.

### 2.18 Folder backup

The menu entry is visible by default. To hide it, turn off **Show folder backup in the top-right menu** under Settings → Appearance settings. You can still open Folder backup through Feature search. Scheduled backups continue to run.

1. Add an SMB or WebDAV connection. In the main menu open Folder backup and create a backup. Choose a local folder and an existing remote folder. Include the share name for SMB.
2. Separate exclusions with commas, e.g. `*.tmp,*.bak`. Run manually, every six hours or daily. You can require Wi-Fi and limit automatic runs to charging periods.
3. Choose Preview backup to review uploads, separate versions and exclusions, then save and back up. Uploads are one-way. Different contents under the same name are saved separately. Deleting local files or removing the task keeps remote copies.

The quick check skips backed-up files by size and modification time. Choose Verify contents to read and compare both copies without writing to the server. This may use substantial data. Review the result before choosing Back up differences.

## 3. APK tools

### 3.1 Opening the APK menu

1. Tap an APK in the file list to see app information.
2. Tap Function at the bottom.
3. Choose a tool and follow the prompts to configure it.

Some tools require a signing key, output folder or mode. Back up the original APK before you start.

When installing from network storage, NP Manager reads the remote file again and reopens app information if the preview cache has expired. Check the package name, version and signature before tapping Install again.

To use another installer, long-press Install in the APK information window and select an app from the list. Long-press an app in that list to set it as the default system installer or open its app details. You can also change the default under Settings → APK settings → Custom system installer app. If several installers are available and no default is set, Android may ask you to choose one. If your installer is unavailable, long-press Install again to select another.

**Installer compatibility mode.** If Android always takes over installation, long-press **Install**, then long-press an app that accepts shared APKs and choose **Install in compatibility mode**. NP shares the APK with that app. Choose a trusted installer.

**Flutter analysis.** In the header of the information window for an APK, split package or installed app, open **Flutter analysis**. Select an architecture to browse Dart functions, or inspect assets and dependencies. If `libapp.so` is missing, check the architecture split. **Export report** offers to analyze all architectures first.

**Unity assets.** Long-press an APK, APKS, APKM, XAPK, OBB or Unity file (such as `.bundle`, `.unity3d`, `.assets` or `.ab`). Choose **Unity Asset Browser** under **Open with** or **Tools**. Install the plugin when prompted.

### 3.2 Common actions

**Sign APK**

- Sign again with an existing key or create a new one.
- Choose signature schemes and whether to retain the original v1 signature data.
- For incremental installation on Android 11 or later, enable V4 to generate a companion `.idsig` file. Enable V2 or V3 as well.
- In Manage keys, tap a key name to rename or delete it, or select multiple keys to delete together.
- Split packages in `.apks`, `.xapk` and `.apkm` use the same dialog. Repacking preserves the V4 companion file for each split.
- Under Settings → APK settings, enable automatic signing and alignment on signing to apply both when saving edits.

**Inspect and compare**

- View signature shows signature schemes, certificates, fingerprints and V4 file status.
- Select two APKs in one pane or one in each, long-press and choose APK comparison. The app saves and opens a text report of added, removed, changed, moved and unchanged entries.

**Other actions**

- APK Cloner changes the package name so both versions can be installed together.
- Signature check strength test evaluates the signature verification logic of your own app. Use it only with authorization.
- One-click random signing generates random signing details and signs the APK again.
- APK alignment uses zipalign to improve loading and reduce memory use.
- APK pseudo-encryption and its reverse change or restore ZIP encryption flags.
- Remove debugging information strips DEX debug data to reduce size and make analysis harder.
- Data reuse stores identical APK data once to save space.
- Change entry timestamps in bulk. The earliest allowed date, 1980-01-01, is the default.
- Inject file provider adds the NP file provider to an APK. After installing and starting the authorized app, grant access to its data through Add storage → Local storage without Root.

### 3.3 App management

Open Sidebar → Tools → App Management.

- Browse, sort and search installed apps. Show or hide system apps.
- Tap the button beside an app to extract its APK. If a file has the same name, tap Locate to inspect it. Replacement requires confirmation. Rename the existing file first to keep both.
- Long-press or use the menu to share an app, open Android app details or export an app inventory.
- The top menu lets you select all, invert or clear the selection and sort.
- Hiding or restoring installed apps requires Root or Dhizuku. Restore an app using the same access method used to hide it. Hide in NP in the file list applies only to files and folders.
- Without Root or Shizuku, uninstalling opens the system uninstall screen.

### 3.4 Editing files inside an APK

Tap View in the APK information window to browse the archive.

- `classes.dex` opens the DEX editor for reading and editing Smali and searching classes and methods.
- `resources.arsc` opens the ARSC resource editor.
- `AndroidManifest.xml` and other XML files open in the AXML editor to inspect and edit attributes.
- `lib/**/*.so` opens the SO editor with an ELF overview, symbols, disassembly and hex view.
- Browse, replace, add and remove files in `assets`, `res` and other folders as usual.

Follow the prompts to save and update the APK. Automatic signing uses your current settings.

NP Manager verifies the written content and checks the signature after automatic signing. If verification fails, it attempts to restore the original package. Check the original and backup for damage before continuing to edit or install.

To switch keys, long-press the auto-sign checkbox, select an existing key and confirm. Cancel to keep the current setting.

### 3.5 Obfuscation and protection

The APK menu also includes these advanced tools.

- APK obfuscation, Super obfuscation 5.0, control flow obfuscation 8.0 and milk, control flow deobfuscation.
- RES obfuscation, deobfuscation and trimming.
- DEX string decryption, deobfuscation and obfuscation dictionary extraction.
- Resource file encryption 3.0, asset content encryption and APK string encryption.
- DEX virtualization, APK DEX2C, APK DEX2C PRO and APK VM protection.
- Function extraction protection, one-click app protection, signature verification, randomized SourceFile names, restoring entry information from the original APK and both one-click tool groups.
- General editor, XML translation, XML decompilation under RES, DEX splitting and merging, package and class name replacement.
- The DEX virtualization options let you choose whether to use reflection for fields, methods and constructors.

These tools have many options and can affect APK structure, signatures and runtime behavior. Keep the original and verify results in a test environment first.

APK SO protection relies on YingAn, a third-party service that may be temporarily unavailable. You can still edit and compare SO files locally.

Only upload original, unprotected arm64-v8a ELF/.so files you have permission to share. Check the selected functions and the cost in points before submitting. Download the result from task history within 24 hours of completion.

## 4. Editors and viewers

**How to open common files**

- **Images** — Tap an ICO file to view the icon. APNG plays the full animation with play/pause, loop count and frame counter. TIFF/TIF supports multi-page scans (LZW, Deflate, PackBits, CCITT G3/G4 and JPEG, including big-endian and 1/8/16-bit samples). DDS supports DXT1/3/5, BC4/5, BC7 and uncompressed textures (top mip only). CR2/ARW/DNG show the embedded JPEG preview with orientation applied. On Android 12 and later, the viewer uses the system decoder for AVIF.
- **CorelDRAW** — Tap a `.cdr` file or choose the CDR viewer under Open with; it can also be opened or shared from another app. Files up to 32 MiB show embedded vector pages and provide previous/next page controls. Larger files fall back to the embedded thumbnail. If no readable preview page exists, the file is damaged or staging exceeds its limit, the viewer reports that it cannot preview the file. The preview is read-only and does not edit or save the CDR.
- **Photoshop** — Tap a `.psd` file or choose the PSD viewer under Open with; it can also be opened or shared from another app. The viewer shows the saved composite (`composite.png`) for raw or RLE-compressed 8-bit RGB and grayscale images, with a maximum preview edge of 2048 pixels. If unavailable, it tries the embedded JPEG thumbnail (`thumbnail.png`). You cannot edit layers or save changes to the PSD.
- **TGA (Targa)** Open a `.tga` file in a folder or ZIP, select the TGA viewer under Open with, or open or share the image from another app. The viewer supports uncompressed and RLE true-color, indexed and grayscale images. The preview is limited to 2048 pixels on its longest side and leaves the file unchanged.
- **HDR (Radiance)** Open a `.hdr` file in a folder or ZIP, select HDR preview under Open with, or open or share the image from another app. The viewer supports uncompressed, new-style RLE and old-style run-length RGBE environment maps and panoramas, converted to SDR with automatic exposure and tone mapping; the preview is limited to 2048 pixels on its longest side and never writes back to the file. CIE XYZ (`32-bit_rle_xyze`) and `.exr` are not supported, screen HDR output is not enabled, and panoramas are shown flat without spherical projection.
- **EXR (OpenEXR)** Open a `.exr` file in a folder or ZIP, select EXR preview under Open with, or open or share the image from another app. The viewer supports scanline images with no compression, RLE, ZIP or ZIPS; HALF/FLOAT/UINT channels; RGB(A) or single-channel grayscale; and XYZE (converted from CIE XYZ to sRGB). Images are shown in SDR with automatic exposure and tone mapping, and you can adjust exposure, switch the tone mapping and export PNG/JPEG inside the viewer. The preview is limited to 2048 pixels on its longest side and never writes back to the file. Tiled, deep and multi-part files and DWAA/DWAB/PIZ/PXR24/B44 compression are not supported.
- **Ultra HDR photos.** Open a photo with a gain map in the image viewer. Android 14 or later with an HDR display can show the full dynamic range. Other devices show SDR.
- **Fonts** — Tap a TTF, OTF, WOFF or WOFF2 file to preview the typeface. WOFF2 is validated (header, table directory and size limits) and rendered in an offline WebView; truncated, forged or oversized files report a failure and leave the original unchanged.
- **CUE sheets** — Tap a `.cue` file or choose the CUE sheet action under Open with to view the album and track list; tap a track to play the referenced audio in the music player. UTF-8/GBK, single-file multi-track and multi-file sheets are supported. Paths containing `..` or absolute paths are rejected. Inside ZIP files only same-folder audio is read; when a CUE sheet is shared as a single external URI, open it from its folder to allow sibling audio playback.
- **EML email** — Shows subject, sender, recipients, date, HTML/plain-text body and inline images. Attachments can be opened or saved. HTML bodies render offline and never load remote resources.
- **MOBI/AZW3** — DRM-free MOBI6 and KF8/AZW3 books open in the reader with TOC, paging, search, fonts, themes, progress and images. DRM-protected, damaged or oversized files report a failure.
- **XPS/OXPS** — Offline fixed-layout preview with paths, text (fallback system font when embedded fonts are unavailable), images, zoom and paging. Complex layouts may differ from the original.
- **Text and binary files** — The text editor highlights YAML syntax (`.yml`, `.yaml`) and can display `.tex` source. To inspect the raw bytes of a `.bin` or `.hex` file, long-press it and choose the hex editor.
- **Java** — Open a `.jar` and choose the JAR viewer to browse its folders. Tap a `.class` inside the archive or on its own to view decompiled code.
- **Music** — MIDI playback (`.mid`, `.midi`) depends on the device. Sheet music is unavailable.

### 4.1 Text editor

Tap a text file or long-press a file and choose Edit text.

- Adjust syntax highlighting, line numbers, wrapping, font size and line spacing. In XML/AXML, CSS, HTML, JavaScript, PHP, JSON, Markdown and similar files, recognized hex colors appear as backgrounds with contrasting black or white text.
- Open Code completion in the editor menu. Choose keywords, words in the document or snippets, set the minimum prefix length and number of rows, and decide whether Enter accepts the first suggestion. Type a prefix, tap a suggestion and use Undo to revert. XML suggests tags and attributes. Smali suggests registers, labels and members from the current DEX session according to the instruction.
- Expand groups in the symbols panel, including in night mode.
- Undo, redo, search, replace and go to a line.
- Detect encoding, save as a new file and reset the encoding used to load or save.
- Preview Markdown and HTML. Disable automatic preview in Settings. In Markdown, tap the compass for the contents. Long names and links wrap in tables. Swipe across wide tables to scroll. Markdown preview supports offline LaTeX math with KaTeX (`$...$` inline and `$$...$$` display) and Pandoc-style simple tables. Inline math is parsed only within one line and outside inline code. Long formulas scroll horizontally, and exported HTML inlines the math styles.
- For HTML and Markdown in ZIP files (including nested ZIPs), folders granted through Android’s file picker (SAF), or connected WebDAV folders, keep images, styles and scripts in the document folder or its subfolders. Editor previews use the current unsaved text. ZIP and WebDAV previews load resources on demand only from that folder and its subfolders. External URLs are blocked. WebDAV uses the original connection. Resources are limited to 16 MiB each and 64 MiB per preview.
- When another app shares a single content URI, the preview is read-only and limited to the document itself (up to 8 MiB for Markdown and 16 MiB for HTML). Open it from an authorized folder in NP Manager to load relative images and styles.
- Previewing leaves the ZIP unchanged. When you confirm an update, the editor stops if the original entry is missing or multiple entries share its path. Keep a copy of your edits and check the archive before reopening it.
- HTML, Markdown and JSON previews no longer show a loading dialog, avoiding freezes while content is being processed.
- Compare text side by side or in compact view. Ignore leading and trailing whitespace, spaces, blank lines or case.
- The translation button offers online translation and, on supported devices, system translation via Xiaomi XiaoAI Vision. Other devices show only online translation.
- Convert between Java and Smali.
- Other tools include import, export, statistics, automatic drafts, magnification, guides and symbol input.

- In Markdown, use `[[Note]]` to link a note or `![[Note]]` to embed it. For a flowchart, label a fenced block `mermaid` and enter `graph LR` followed by `A --> B` on the next line. Preview offline and check diagrams and cross-document headings after export.

### 4.2 Hex editor

Long-press a file and choose Hex edit.

- View hex and text side by side, even for large files.
- Undo, redo, save, search and jump to an address.
- View checksums, paste from a file or replace bytes with zeros.
- Changed bytes are highlighted.

### 4.3 DEX and Smali editor

Open a DEX file directly or tap it inside an APK.

- Browse packages and classes, read and edit Smali.
- Search all classes, methods, fields and strings.
- For DEX comparison, select two DEX files or two APKs, long-press and choose DEX comparison. Browse and filter added, removed and changed classes and view Smali on both sides. DEX entries in archives are supported.
- Repair DEX files or select several to merge them.
- Export content using rules. Dex Edit Plus also supports batch export, and the menu shows only the actions available on the current page.
- After another search in DEX or ARSC, tap Back to previous search results to revisit the preceding matches.

### 4.4 ARSC editor

Tap `resources.arsc`.

- Browse resources by type.
- Inspect and edit values, names and configurations.
- Search resources, copy resource IDs and jump to references.
- Delete and export resources in bulk. The menu shows only the actions available on the current page.
- Compare ARSC files.

### 4.5 SO editor

ARM32 libraries support instruction and hex editing. In the assembly view, select Auto, ARM or Thumb as appropriate for the function. Save the SO file to write changes.

Tap an SO file.

- The ELF overview shows architecture, entry point, segments, sections and library dependencies.
- Browse and search symbols.
- Disassemble, assemble, view and edit hex data.
- Compare SO files and group results by file, function or difference type.
- Open functions or constants from the structural overview. Scroll across functions in assembly, follow a branch or tap a string preview to see the full text or its hex location. Assembly and pseudocode stay linked in full screen.
- Filter cross-references by type and select one to locate it in the assembly pane. Previous and Next stay within the filter. Collapse the list to read more and return to the highlighted call site. Filter constants by section or jump to an address. Check the UTF-8 byte limit when editing strings.

The function view links positions across pseudocode, assembly and the control flow graph. In the hex editor, jump to offsets, replace bytes without changing length and undo changes in groups. Apply changes sends edits back to the SO editor. Save the SO to write them to disk.

**Inspect Dart information in Flutter apps**

1. Open an SO with a Dart AOT snapshot, usually `libapp.so`, and choose Browse Dart in the browser view. Dart 2.15 legacy, 2.17/2.18, 2.19, 32-bit 3.x and Aion custom-engine snapshots are supported; 32-bit Flutter snapshots can also be parsed.
2. Choose classes, methods, fields, strings, object pool, references or calls and filter by keyword. If several names refer to the same code, tap an alias to view or copy it. Global search also finds Dart AOT string constants and function names.
3. The constants page shows and edits Dart AOT string constants. The references page lists call sites and object pool entries; tap one to jump there, and step through them with the bottom reference bar. Only strings marked Edit can be changed. Keep the encoding and byte length, avoid control characters and duplicate constants. All references to the string are affected. Hash lookups may change, so test on a copy first.

Available details depend on the snapshot version and remaining symbols. If the instruction table cannot be parsed, the ELF index is still available.

Filter by Dart file path or class, then find a function. Use the call tree to inspect callers and callees. Jump from pseudocode to assembly to check arguments and branches. Export an index for lookup or a Dart skeleton for structure. The skeleton cannot recover original source code.

### 4.6 Viewing and editing images

- Tap an image to open the viewer. Swipe between images in the folder, pinch to zoom, tap to toggle the toolbar or tap the page number to jump.
- The menu offers compression, conversion, location removal, sharing, background color, copying, saving to the gallery, Save as, wallpaper, details and opening the containing folder. For online images you can download or copy the link.
- Tap Edit to crop, rotate, flip, resize or adjust brightness. Undo and redo are available. Save a copy, use Save as or overwrite the original. Choose JPEG, PNG or WebP, quality, longest edge or target file size, and whether to keep metadata.
- For still images, **Export at full resolution** avoids downsampling to save memory. Choose the output format separately. To strip GPS coordinates, select **Remove location only**. Check dimensions and metadata before sharing.
- After editing, drag the comparison divider to see before and after, including in full screen. To compare files, open image comparison in the image toolbox, pick two pictures and use the slider or side-by-side view. For equal dimensions, switch to differences, set a tolerance and export the difference image at original size.
- Mark frequently used image tools as favorites. The viewer remembers whether the thumbnail strip is visible, including for GIF and SVG images.
- The Cast button in the top bar sends images from local or network storage to a TV or casting device on the same network. Keep the screen on and stay on this screen while casting, or the TV may stop. If no device is found, make sure it supports DLNA and is connected to the same network as the phone.
- For GIFs, play or pause, check the current frame and total count or save a frame. Edit opens GIF tools for the animation (section 5.6).
- The standard editor handles still images. HEIC requires Android 9 or later. Overwriting the original is irreversible.
- See Sidebar → Tools → Image tools for more options (sections 5.2 and 5.3).

### 4.7 E-book reader

- EPUB and FB2 (.fb2/.fbz/.fb2.zip) open in the reader. TXT opens in the editor by default. Enable the TXT reader option under Settings → Text editor or choose Reading mode in the editor menu.
- Reader menu → My bookshelf collects reading records and progress for e-books, comics, PDF and Office documents. Filter by all, favorites, e-books, comics, PDF or documents, switch between list and grid, sort by title or progress, search by title, author or format, continue reading and remove records in bulk. By default, only the record is removed. Select the option to permanently delete the source file only if you also want to erase the original. Use Favorite in the reader menu or the star on a book card to add a book.
- When opening an EPUB in a folder or a ZIP, the reader loads illustrations from inside the book. It distinguishes plus signs from spaces and prefers exact case matches. Missing images are not loaded from folders beside the EPUB. For EPUB 2 and 3, the reader resolves chapter links relative to the table of contents file so that chapters with the same filename in different folders open correctly.
- The toolbar includes contents, font, brightness and More. Reading settings cover theme, font and size, line and paragraph spacing, margins, page turns and animation (slide, cover or none), volume key navigation, landscape two-page view and white margin trimming.
- Set screen timeout to system default, 2, 5 or 10 minutes or always on. Toggle the system status bar.
- In scrolling mode, turn on automatic scrolling and adjust its speed. Scrolling past a chapter boundary opens the next or previous chapter.
- Long-press to select text for copying, sharing, dictionary lookup or translation. The menu includes search, editing, reading aloud, sharing and recent books.
- Choose a system speech engine and voice. The reader remembers speed and pitch and offers a sleep timer.
- Large books or books with many chapters may load one chapter at a time.

### 4.8 Comics

- Tap a .cbz, .cbr, .cb7 or .cbt archive. Continuous scrolling is the default and your page is saved automatically.
- The menu includes reading mode, settings, recent titles, right-to-left reading for manga and Exit.
- The reader stays in the current archive. Open the next one manually. Enter a password for encrypted archives.

### 4.9 PDF and OFD documents

- Tap a PDF to zoom and pan. The menu offers rotation, page navigation, reading mode, contents, history, recent files, settings, text search, copying page text, thumbnails, reading aloud and exporting a page as an image.
- Tools at the top lets you encrypt, split, delete pages, watermark, extract pages and decrypt. PDF conversion exports to Word, PPT, Excel or a long image.
- OFD preview supports rotation, reading mode, search, settings, recent files and export. Export the current page as an image or PDF, or the document as a long image or full PDF.
- OFD pages can share embedded images. If an image is missing, the viewer warns that the preview may be incomplete. It does not load a file with the same name from beside the document.
- You can read archived PDFs, but must extract them locally before changes such as encryption or page deletion. Scans need a text layer for search and copying. Complex OFD elements may render incompletely.

### 4.10 Word and Office documents

- DOC/DOCX opens in text preview. PPTX/PPSX and XLSX/XLSM/XLSB/XLS/CSV open in layout preview. RTF uses a basic text view; ODT/ODS/ODP use an offline rich HTML preview (headings, text styles, lists, merged table cells, embedded images and page breaks; read-only and not guaranteed to match office software layout). First convert older PPT/PPS and WPS/ET/DPS files to the corresponding PPTX, DOCX or XLSX format.
- When you open a PPTX file in a folder or ZIP, the viewer reads pictures and media from the presentation. Embedded pictures also appear when slide layouts and masters use custom filenames. Slides can also display embedded background images referenced directly from the theme. Tap the playback controls to play embedded media supported by the system WebView, such as MP3 or MP4. For missing or externally linked video, the viewer shows the embedded poster if available. Embed resources in the presentation. Files beside it are not loaded automatically.
- Embed images in DOCX files. In DOCX layout preview, externally linked images in the body, headers, footers, and list bullets appear as crosses. The viewer does not substitute embedded images with the same name. For XLSX references to other workbooks, preview uses saved formula results without opening nearby workbooks to recalculate them. If a numeric formula has no saved result, the cell stays blank. Tap it to view the formula. If results are missing or outdated, refresh and save the file in a spreadsheet application first.
- Use the menu to rotate, jump, change reading mode, open contents, settings or recent documents, print or export PDF. Search within Word and spreadsheet pages or view slide notes.
- Long-press to copy text. Word pagination and spacing, PPTX masters, SmartArt and gradient outlines may differ. Export a PDF from the original editor for fixed layout. Files over 48 MB or an old system WebView may prevent preview.

### 4.11 Video playback

- In video playback settings, the persistent progress, battery and time display is off by default. Enable it to see position, duration, battery and the current time with controls hidden or locked. The clock follows the system time zone. Picture-in-picture hides this display.
- Pinch the floating window or drag a corner to resize. Headset buttons control play, pause and queue navigation. MKV and WebM properties include tracks, subtitles and frame rate when available.

- Tap a video. Double-tap the center to pause or resume, or the left or right side to seek back or forward 10 seconds. Swipe vertically on the left for brightness or on the right for volume. Swipe horizontally to preview a position. Hold to boost playback speed temporarily (choose 2x, 3x or 4x in playback settings). Pinch to zoom the picture and drag it; after zooming, drag with one finger to pan. Double-tap to restore the original picture. The bottom speed panel fine-tunes from 0.25x to 4.00x, and the top-right menu offers Audio effects (bass boost and loudness).
- Built-in software decoding: local or SAF files in RM, RMVB, WMV, ASF, AVI, DivX, FLV and F4V formats fall back to the built-in libav decoder when the system lacks a container or decoder. Stalled or failed software playback offers retry or Open with.
- AC-3 and E-AC-3 have a built-in software decoder fallback. When the device lacks a decoder for DTS and similar audio tracks, local videos can play PCM decoded live by the FFmpeg extension pack's foreground service. You can also choose Audio to AAC (Fast) in the confirmation dialog to copy video and subtitles and convert only the audio track to AAC, usually in a few seconds. Both options require the FFmpeg extension pack.
- Drag to preview frames, slide up for finer seeking and pinch to zoom. Choose Listen in background to switch apps or enable Keep listening when leaving the player in playback settings.
- Select audio and video files together, hold the selection and choose Tools → Listen to selected media in order. Tap a queue item to switch, drag to reorder or enable repeat or shuffle. Continue watching restores the queue and position. For batch conversion see 5.13.
- The top-right menu offers link copying, direct-link downloads, properties, tools, tracks, subtitle loading and settings, Open with, Continue watching, playback settings, floating window and deletion. For videos with a savable source, it also shows My Videos, Favorite and Add to playlist.
- The built-in player looks for SRT, ASS, VTT or SSA subtitles in the video folder. An exact name takes priority over language variants like `movie.en.vtt`. For WebDAV videos, the player uses the same connection to find subtitles and needs permission to list the folder and read files. Inside a ZIP, including a nested ZIP, choose the video player under Open with. Only subtitles in the same folder of the current archive are matched. Network storage and ZIP previews load one matching file up to 8 MiB. Use Load subtitles to switch files. The player reads only the selected subtitle file (up to 8 MiB). If it is empty, too large or unreadable, the current subtitles stay in place. Subtitle settings apply the delay to both short and full WebVTT timestamps, including cues that cross the one-hour mark. For local matching, place the subtitle file itself in the video folder. The player skips symbolic links. For unmarked subtitles with invalid UTF-8, the player tries GBK even at zero delay. You can also adjust the delay for UTF-16 subtitles with a byte order mark. Automatically matched local files over 8 MiB play directly without conversion or timing changes. The original stays unchanged.
- In a local folder, a ZIP or a connected WebDAV folder, long-press an M3U or M3U8 file and select the video player under Open with. Regular lists play media referenced by relative paths in order. Offline HLS supports variant playlists, TS segments and fMP4 with an initialization segment. Keep relative paths within the playlist folder or its subfolders. Only completed, unencrypted on-demand streams are supported. Separate audio renditions, parent paths, absolute paths and online URLs are unsupported. The player caches files before playback, up to 128 MiB per media file and 256 MiB in total. If a playlist, media file or segment is empty, replace the file at the reported path and reopen the playlist.
- Configure continuous playback, repeat, saved position, Continue watching in the home menu, automatic rotation, aspect ratio and the long-press boost speed (2x/3x/4x). You can also enable Show the background video playback bar. When enabled, a movable floating bar appears on the file screen while listening in the background; after dragging it to a position, it stays reachable when you reopen the file screen or rotate the device.
- The Video properties menu item shows the full path and other source details. Long-press the path or any row to copy it.
- Video tools support transcoding, trimming with optional precise re-encoding, stream extraction for audio or video and custom commands. Enter `00:03.250` to cut at 3 seconds and 250 milliseconds. Dragging the selection preserves milliseconds. Opening the trim tool after playback ends selects the entire video. Choose re-encoding for precise cuts.
- For a local video, open **Video tools → Local effects and compositing**. Choose a time range and draw a mask to blur an area or remove a logo. To move the mask, set its start and end positions with keyframes. Preview before exporting and install the FFmpeg plugin if prompted. If the last frame cannot be decoded, the preview may move back slightly. The export range stays the same.
- Add a second video for picture-in-picture and use chroma key to remove a background. The mix keeps the main audio track. Export a selected area as transparent MOV. Transparent areas appear black in the preview. For MP4/M4V, use **Edit metadata** to save edited tags in a copy.
- Removing a video from a My Videos playlist can also permanently delete its source file. See 4.15.
- Auto-rotation starts off. Floating windows need overlay permission. Properties and video tools are unavailable for network video.

### 4.12 Music player and library

- **More → Playback and display settings → Auto-resume music** is on by default. Music interrupted by a web page or another app resumes when that audio stops. Turn it off to resume manually. Simultaneous playback separately allows both sources to play together.

- Open **My Music** from the sidebar or Tool center. Browse by artist or album on the home tab. Choose **Organize music** to find duplicates or tracks missing lyrics, artwork or tags. Use **Unavailable songs** to review missing files, then choose **Relink missing songs**. Review and confirm the proposed links for files with a single available match by filename.
- Under **Music sources** on the home tab, tap Add. Choose Jellyfin, Emby or OpenSubsonic (such as Navidrome), enter the server URL and credentials (an API key for OpenSubsonic), then select a library. Prefer HTTPS. Enabling sync shares favorite changes and playback history with the server. Refreshing all sources updates enabled folder playlists and servers and skips paused sources.
- From the top-right menu, create a playlist, use a folder as one, import a playlist or open the mini player. Long-press a playlist to play all, share, rename or delete.
- After creating a playlist from a folder, open its folder sync settings. Enable automatic sync, include subfolders, filter by minimum duration and extension or restore excluded songs. Unlinking can keep the songs in the playlist and leaves source files intact.
- Search with Pinyin, queue a song next or last and locate the current track. In player and lyrics settings choose a vinyl or minimal layout, change alignment and enable word highlighting. Translations and transliterations depend on the lyrics provided.
- In Sidebar → Tools → Streaming, enter a URL. Automatic mode selects a player based on the tracks. Save online music to favorites or playlists. If a link expires, supply a working URL.
- The player offers a queue, shuffle, repeat, lyrics (matching .lrc or embedded), equalizer, speed, sleep timer, favorites, playlists and background playback. The bottom bar provides Lyrics, My Music, Favorite and More; the sleep timer and other options live under More, and My Music returns to the library.
- For music in local folders, folders granted through Android’s file picker (SAF), WebDAV or archives (including nested ZIPs), the player looks for matching files in the same folder. It prefers LRC and also supports ELRC, SRT and VTT, up to 1 MiB each. WebDAV requires permission to list the folder and read files. If the connection expires, the player skips local files with the same name. For local matching, place the lyrics file itself in the music folder. The player skips symbolic links.
- Under More, Properties shows the source address, title, artist, album and duration, and lets you copy the link or source path. Long-press a local song in the library or a playlist and choose Show in file list to locate it.
- Open Playback & display settings in the More menu to switch Keep player screen on, Desktop lyrics, Lock desktop lyrics, Volume balance, Play alongside other apps and Smart transition (fade in and out between tracks). Desktop lyrics are off by default. Turning them on also enables floating display and asks for overlay permission; when timed lyrics are available they replace the mini player with the current line and translation (white text with shadow). Tap the lyrics to expand a control bar (close, lock, previous, play/pause, next, settings). Drag the lyrics to move them and remember the position; Lock desktop lyrics prevents dragging.
- Choose Landscape in the More menu to force landscape playback, with the vinyl on the left and lyrics on the right on screen, while the screen stays on. Back or Exit landscape restores automatic rotation first.
- In the play queue, long-press a track and choose Remove from play queue, or remove a track from a playlist. In the confirmation dialog you can select Also permanently delete the source file. Local and accessible network files are deleted permanently, and the track leaves the queue or playlist only after deletion succeeds. Items in the Recycle Bin cannot be deleted this way.
- Tap the volume icon to change system media volume with the slider, plus and minus buttons or 20%, 40%, 60% and 80% presets. Tap mute again to restore the last audible level. Undo restores the level from before you opened the panel.
- Tap lyrics to return to the record view. Double-tap a line to seek to it. Scrolling highlights a line, which you can tap to jump. Adjust timing in 0.5-second steps.
- The top shows the file name by default, while the cover area prefers song tags. In the top-right menu → Title display, choose song info (title · artist) or file name without extension.
- Open Audio tools from the library menu or Tools in the player. Convert to MP3, extract tracks, trim, merge, fade in or out, change speed, normalize loudness or split at silence. Tags and cover edits MP3 (ID3) and FLAC titles, artists, albums, years, track numbers, genres, composers, lyricists, comments and embedded lyrics.
- The home screen widget shows cover art and lyrics in light and dark themes. Preview it when adding it.
- Customize the mini player’s text and background colors. In mini player settings you can enable Show outside the app and Show floating lyrics, and open Floating lyrics style for a preview. Adjust the lyrics background opacity and colors separately, and drag the bar or lyrics in the preview to reposition both together. In the floating overlay, dragging the bar or lyrics moves them together. Lyrics stick to the bar automatically (below it when there is room, otherwise above), stay centered with the bar and fit their text width. When there are no timed lyrics, the mini player is shown; when Desktop lyrics is enabled and timed lyrics exist, the desktop lyrics are shown instead.
- Online songs cannot use local lyrics. Tags are read-only for unsupported formats. Download direct-link audio before using audio tools. The default Favorites playlist cannot be renamed or deleted.

### 4.13 Database editor

- Tap a .db, .sqlite, .sqlite3 or .db3 file, including inside an archive.
- Close the app using the database, then copy the database and its sibling `-wal` file together if present. Files copied at different times may show stale records even if the integrity check passes.
- When opening a database in a ZIP, NP merges and verifies the matching sibling `-wal` in a working copy. Saving back removes the merged log and old index for that database. If a nonempty `-journal` is present or the WAL cannot be verified, close the source database and create a new archive.
- When you open an SQLite database inside an ISO, CAB, 7z, TAR or TAR.GZ file, confirm to create a separate copy in shared Downloads. The database and its adjacent `-wal` must total at most 512 MiB uncompressed. Nested archives use only logs in the current archive. Edits affect only the copy.
- Before opening an SQLite database over WebDAV, close the source database and make sure you can list the folder and read the database and logs. Once you confirm, NP reads the database and its adjacent `-wal` twice and verifies the merged copy before saving it to shared Downloads. Edits stay local. A nonempty `-journal`, changes during copying or a failed log check stop the operation.
- Inspect table structure and data. The table list shows the column and row count of each table. Sort, search, add, edit, clone or delete records, delete in bulk, import CSV, export CSV/JSON/SQL or clear a table.
- Large tables open in pages. Jump to a displayed row number, freeze a column, include or exclude a cell value and save filters. Cancel a slow sort or filter if needed. Displayed row numbers change with sorting and filtering.
- Editing and cloning use the stored value type. Preview large attachments or export them in chunks. Review pending changes before saving and undo or redo recent row operations. Correct constraint violations and retry. If another app changed the file, check the latest data first.
- The top-right menu includes the SQL console, database export, information with integrity checks and VACUUM/ANALYZE, backup restoration, internal tables, settings and Exit.
- On exit, confirm saving changes. For archived databases, confirm updating the archive as well.
- SQLCipher databases are unsupported. Back up first. If the owning app is running, follow the prompt to force-stop it to prevent concurrent writes and data loss.

### 4.14 Opening files in other apps

- Long-press a file → Open with, or use the chooser when it appears after tapping a file. Search for an app or browse built-in tools, system suggestions, text, images, video, audio and all apps.
- Long-press a tool or app icon to set the default for that extension. Matching files then open directly.
- In the chooser, open Help → Manage to review or remove defaults.
- Defaults require an extension and exclude network files, archive entries and APKs. Removing the selected app restores normal selection.

### 4.15 My Videos and playlists

Open My Videos from the sidebar or Tool center, or choose My Videos in the video player's top-right menu. The library has five tabs: Playlists, Recently played, All videos, Search and Folders.

- The default Favorites playlist stores videos favorited from the player menu and cannot be renamed or deleted. The top-right menu offers New playlist and Use folder as playlist. A folder playlist scans videos in that folder and its subfolders and stores their paths; use Refresh in the playlist menu to scan again. Deleting a playlist does not delete video files.
- Inside a playlist, the top-right menu provides Play all, Add local videos, Add online video (enter an http/https direct URL and an optional title), Sort, Rename, Clear and Delete; folder playlists also offer Refresh. The top shows the video count and total duration, and you can search by title or file name.
- Long-press a video to play, favorite it or add it to another playlist. Local and accessible videos also offer Show in file list and Remove. When removing from a playlist, tick Also permanently delete the source file in the confirmation dialog: local or accessible network files are deleted first and the entry is removed only after deletion succeeds. Missing files are removed directly.
- The video player's top-right menu shows Favorite and Add to playlist for videos whose source can be saved. When a Favorites list or playlist contains only one video, the next episode no longer jumps to another video in the same folder.

### 4.16 Batch stream checking

Open Sidebar → Tools → Streaming and tap Batch check at the top right. The current URL is filled in automatically.

- Enter one http/https address per line, or tap Import to choose a text file up to 1 MB or Paste from the clipboard. Check settings sets concurrency, per-URL timeout and Deep check (verify the first HLS segment).
- Tap Start check to probe each address; stop at any time. Results mark each line as working, dead, invalid or skipped and explain HTTP status, timeout, non-media response or unavailable segment. Non-HTTP lines are skipped and kept unchanged.
- After checking, tap Remove dead addresses to drop dead or invalid entries (the confirmation shows how many will be removed and kept), keeping working and skipped lines. Copy or Export the cleaned text, or tap a working address to play it.
- Batch check only sends network requests and does not edit your original text until you choose to remove, copy or export.

### 4.17 Motion photos

Open a marked thumbnail and tap the motion playback button. The lower-left edit button opens the regular, NinePatch or motion photo editor according to the image. The clip can be embedded or paired. Keep the matching .MOV or .mov beside the photo with the same base name and original pairing metadata.

1. Scrub the timeline, pause and step one frame at a time. Set the current frame as the cover for the still view, or save it separately as a picture.
2. Drag the selection handles. Keep selection trims both ends. Remove selection cuts out the marked section. Choose a new cover if you removed its frame.
3. Mute drops the audio. Undo or redo individual edits, or reset everything. Save a copy creates a new motion photo. Trimming and removing audio require the FFmpeg extension.

Choose **LIVE → MP4** for video or **LIVE → GIF** for a silent animation. Install FFmpeg when prompted. For a smaller GIF, lower the long edge and frame rate first.

| GIF option | Default and range | Effect |
|---|---|---|
| Long edge | 640 px, 16–1920 | Scales proportionally by width in landscape or height in portrait |
| Frame rate | 12 fps, 1–50 | Higher rates make motion smoother and usually increase file size |
| Colors | 256, 4–256 | Limits the palette. Reduce for simple graphics, keep 256 for photos |
| Loop | 0, 0–65535 | Zero repeats forever. Positive values set the repeat count |
| Dithering | On | Blends neighboring pixels to reduce banding. Disable if solid areas look grainy |

### 4.18 Offline 3D models

Open a file with the 3D model viewer. Supported formats include GLB, glTF (including legacy files), single-file S3M, OBJ, STL, PLY, FBX, DAE, 3DS, 3MF, AMF, WRL/VRML, USDZ, KMZ, MD2, MD3, DirectX X (text), X3D, PCD, XYZ, VTK, VOX, STEP/STP, IGES/IGS and BREP/BRP. The viewer chooses a limit at launch based on total and available memory. GLB, VRM, STL and 3MF files can be up to 64, 128 or 256 MiB. Other 3D files can be up to 64, 96 or 128 MiB. The corresponding combined limit for unpacked 3MF models and textures is 256, 384 or 512 MiB. Complex meshes and large textures may exhaust memory below these limits. For glTF, keep BIN files and textures in the same folder or its subfolders with their relative paths intact. Open from NP or inside the archive. Another app may share only the main file.

You can open multi-file models directly inside ZIP, 7z, TAR.GZ, ISO and CAB files. Nested archives use only files from the current archive. For glTF, GLB, VRM, OBJ, FBX, DAE, 3DS, WRL/VRML, MD2, MD3, DirectX X, X3D, PMX and VMD, external resources normally have a limit of 64 MiB each and 128 MiB in total. For glTF, GLB and VRM, the memory tier allows 64, 128 or 256 MiB per external BIN and 128, 192 or 320 MiB in total for external resources, respectively. Each preview allows up to 256 resource requests. If a VRM file references an external BIN, keep its relative path intact.

3DS and VRML 2.0 (.wrl, .vrml) support relative texture paths, including PNG, JPEG and GIF. GIF shows only its first frame and does not play frame animation. For 3DS, an exact filename takes priority. If a texture in the model folder has a single match that differs only in case, the viewer tries that file; ambiguous case variants are treated as missing. VRML uses the first ImageTexture URL and does not fall back to later URLs when it is missing. Geometry remains visible when an image is missing.

MD3 previews show frame 0 (static) and the first declared texture per surface. DirectX `.x` supports text files only; binary `.x`, animation and skeletal data are not parsed. X3D skips external Inline and network URLs, and keeps geometry when a texture is missing.

MD2 previews use the first skin listed in the model. Keep its relative path within the model folder or a subfolder. Supported images include PNG, JPEG, BMP and single-plane 8-bit RLE PCX with a 256-color palette. Each dimension is limited to 4,096 pixels and the total to 4,194,304 pixels. The model remains visible if the image is missing or damaged. If no skin is listed, the viewer does not guess by filename.

For models with companion files, grant access to the model folder using the system folder picker (SAF), then open the model in NP. Sharing a single file does not grant access to its siblings. With Shizuku or WebDAV, make sure the same connection can read the materials, textures and BIN files.

OBJ reads MTL libraries specified by `mtllib`. Texture paths are relative to the MTL file. FBX and DAE also support relative texture paths. Keep all companion files in the model folder or its subfolders, including inside archives. Absolute paths, network URLs and references outside the model folder are blocked. Missing materials or textures may leave only the base colors visible.

- **MMD** — Open a PMX model with its texture paths intact. To play a VMD motion, place a matching PMX file in the same folder with the same base name, such as `dance.vmd` and `dance.pmx`, then open the VMD in NP.
- **VRM** — Tap a `.vrm` file or select the VRM viewer under Open with for a static front view. Expressions, spring bones and MToon shading may differ from the original.
- **Minecraft packages.** Open `.mcaddon`, `.mcpack`, `.mcworld` or `.mctemplate` to inspect the package. Choose **Open with Minecraft** if the game is installed. To preview a Bedrock entity from the behavior pack’s `entities/` folder, keep the resource pack beside the behavior pack with both `manifest.json` files intact. Check the dependency UUID and entity identifier if the model is missing.
- **Minecraft** — Open a JSON file in NP and choose the 3D model viewer. Java Edition block models can define `elements` or inherit them from a parent. Keep the pack’s `assets/<namespace>/models/` and `textures/` folders together. The viewer resolves parents and PNGs within the same `assets` folder, including child overrides and `#` texture variables. The default namespace is `minecraft`. When a Java model references a vanilla parent that the pack does not include, the viewer provides built-in templates (`block/block`, `cube`, `cube_all`, `cube_bottom_top`, `cube_column`, `cube_column_horizontal`, `cube_top`, `cube_directional`, `cube_mirrored`, `orientable`, `orientable_with_bottom`, `orientable_vertical`, `cross`, `tinted_cross`, `leaves`); a matching parent file in the pack takes precedence. If an unresolved vanilla template leaves a model without geometry, it falls back to a cube using a resolvable texture variable and reports the missing resource. Each face can use its own texture region and rotate it in 90° steps. Rotating an element with `rescale` preserves its original texture region. Keep the animation file next to the PNG (for example, `magma.png.mcmeta`) for automatic playback. Tap Spin → Animation to pause or resume. Custom frame order, timing and interpolation are supported. Large animations switch to discrete frames when the interpolation pixel budget is exceeded. Available geometry remains visible if textures are missing. Sharing a single JSON file grants no access to related files.
  - **Bedrock Edition** — Open `entity/name.entity.json` to see the textured entity. Keep `models/entity/` and `textures/` in the same pack. The defaults are `geometry.default` and `textures.default`.
    - An entity can combine up to 8 render controllers, written as plain IDs or `{controller: condition}` entries. Conditions use the restricted Molang subset below; false or unsupported conditions skip that entry. Duplicate IDs or malformed entries fall back to the defaults. The viewer first checks `render_controllers/name.render_controllers.json` in the same pack. If the file or ID is missing, it looks for a unique match in the `.render_controllers.json` files directly in that directory. This requires directory listing access and covers up to 32 files (256 KiB each, 1 MiB total).
    - Each controller can reference one model, one to four textures and up to 64 material rules. Multiple controllers combine in order: the last valid model wins, textures are de-duplicated and composited bottom to top (up to 4 layers; a missing or invalid extra layer keeps loaded layers and reports the missing resource), and material rules are appended with later matches winning. Match all bones with `*`, a bone name, or a prefix such as `wing*`. Supported material names are `entity_alphatest` (default alpha cutoff), `entity_alphablend` (blended), `entity_emissive`, `entity_emissive_alpha` and `entity_beam_additive` (additive blending). Other custom material names use `entity_alphatest`; custom vertex or fragment shaders are not executed.
    - The controller can tint a texture using `color`, then blend `overlay_color` over the tinted color by its alpha channel. The overlay changes color only and does not change material opacity. Channels accept constants from 0 to 1 or the restricted Molang subset; omitted channels default to 1, and the last controller that specifies a value wins. Up to 64 `part_visibility` rules show or hide bones using booleans, 0/1 or restricted Molang expressions, with the same ordering as material rules. An unsupported expression ignores that rule set; a set that would hide every cube is ignored so the model stays visible.
    - The restricted Molang evaluator accepts only pure expressions: number, string and boolean literals, arithmetic, comparisons, logic, ternary, parentheses, `math.abs/min/max/floor/ceil/round/sqrt/pow/sin/cos/clamp/mod` and `query.property(...)`. For static previews, `query.is_baby`, `query.variant`, `query.mark_variant` and common state queries default to 0 while `query.is_adult` is 1; animations also expose `query.anim_time` and `query.life_time` in seconds. `scripts.pre_animation`, variables, animation controllers, particles and resource-pack scripts are not executed; unknown queries and dynamic expressions count as unsupported.
    - Skeletal animation reads entries mapped to `animation.*` in `description.animations`, plus unconditional or `{name: condition}` entries in `scripts.animate` (up to 4 active clips). The viewer first checks `animations/name.animation.json`, then looks for a unique matching `.animation.json` file directly in that directory; this requires directory listing access and covers up to 32 files (512 KiB each, 2 MiB total). Bone `rotation`, `position` and `scale` support direct restricted Molang expressions or linear keyframes (up to 32 keys per channel, `animation_length` up to 120 seconds; loops or multiple clips add rotation/position and multiply scale). A missing or malformed referenced animation keeps the static model visible and reports the missing resource; animation controllers and particle effects are not executed.
    - The viewer looks for the selected geometry ID in `name.geo.json` first. If the file or identifier is missing, it checks the `.geo.json` files directly inside `models/entity/` for a unique match. This search requires directory listing access and covers up to 32 files (4 MiB each, 8 MiB total). Opening the geometry JSON directly shows bones and cubes without a texture.
    - If the entity offers alternatives, open **Style** and select **Model** and **Texture** independently. The names come from the pack. For example, choose `baby` and `baby_angry` for an angry baby bee. Manual changes do not automatically pair the two. If loading fails, the current model and texture stay visible. Models with bone animation get a pause/resume animation toggle in the Spin panel.

Drag to orbit and pinch to zoom. GLB and glTF start from the negative X axis. Reset restores the view, stops rotation, clears the section and brings parts back together.

| Control | How to use it |
|---|---|
| View | Pick an axis. Orthographic removes perspective for silhouette comparisons. Grid shows a reference plane |
| Section | Pick X, Y or Z and move the plane from −1 to 1. Select “—” to turn it off |
| Render | Original shows materials, solid emphasizes shape, wireframe shows edges and overlay combines edges and surfaces. Point size for clouds ranges from 1 to 12 |
| Background | Pick a swatch or adjust red, green and blue from 0 to 255 each |
| Lighting | Soft evens out illumination, studio highlights reflections and daylight increases contrast. Shadows toggle cast shadows |
| Light controls | Exposure (0.2–3) changes brightness, ambient light (0–4) fills dark areas and direction (0–360°) moves the light |
| Rotate | Start or pause rotation, reverse direction and adjust speed (0.25–8×). Embedded animation has a separate playback toggle |
| Top left ⓘ | Inspect XYZ extents and mesh, vertex and material counts. Explode (0–2) separates parts where supported |
| Full screen and save | Hide controls or save the current view as a PNG with the current background or transparency |

### 4.19 DWG and DXF drawings

Open the CAD viewer offline. Choose a layout at the top if available. Drag to pan, pinch to zoom and reset to fit the drawing. Toggle layers individually, show all or restore initial visibility. Search part of a label and use ↑ and ↓ to move between hits. Check layout and hidden layers if text is missing. Switch background theme or toggle wireframe when available. Viewing leaves the drawing unchanged.

### 4.20 JSON, SVG, Smali graphs and binary files

In local folders, ZIPs and connected WebDAV folders, SVG previews support `<image>` references to PNG, JPEG and other bitmaps via `href` or `xlink:href`. Keep the images in the same folder or its subfolders. Parent paths, absolute paths and network URLs are blocked. You can still preview the remaining content. Restore missing images before using the SVG menu to convert to PNG.

Native JSON preview starts expanded. Collapse nodes for summaries. SVG also opens natively. Smali graphs group basic blocks into layers. Zoom for detail and locate a high-resolution export before returning. Graph nodes jump back to the matching Smali code, Smali offers View in graph, and you can follow a branch target or copy the current line or the whole node. APK details flag invalid schemes and report V4 sidecar verification separately from installation signatures.

## 5. Toolbox

Open Tools in the sidebar. Use Tool center to choose which tools appear there.

| Tool | Purpose |
| --- | --- |
| Gallery | Browse photos and videos by capture date and manage albums. See 5.17. |
| App Management | Manage installed apps and extract APKs. |
| Toolbox | Open common file and encoding utilities. |
| APK MCP | Let an AI assistant inspect, analyze or process APKs through an MCP client. Enable groups for file transfer, storage analysis, folder comparison, batch tasks, the Python extension pack and browser actions as needed. |
| FTP service | Access device files from a computer over FTP. |
| HTTP service | Access device files in a browser. |
| Downloader | Run multithreaded, resumable HTTP/HTTPS downloads with HLS/DASH video, quality limits and remote tasks. |
| Remote Payload | Enter a ROM URL to browse and download images from payload.bin without downloading the full ROM. |
| LAN transfer | Find nearby devices on the LAN and exchange files. |
| Recycle Bin | Browse, restore or clear deleted files. |
| Storage analysis | Explore disk usage by folder, category, large files, empty folders and recycle bins. |
| Metadata batch | Change modification times or remove GPS or all image metadata in bulk. |
| GIF tools | Inspect, extract frames, create, compress, change speed, reverse and convert to video. |
| VNC Remote Desktop | Connect to a VNC server to view and control a computer from your phone. |
| Java2Smali | Compile Java code to Smali. |
| Smali grammar | Look up instructions and syntax. |
| Network tools | Build requests and inspect responses. |
| Terminal emulator | Run commands and scripts. Adjust font size with the volume keys. Python is provided by an on-demand extension pack (5.10). For Linux, the desktop and Docker, see 5.15. |
| Activity recording | Record the foreground app’s current Activity. |
| Layout Viewer | Inspect the screen layout hierarchy. Requires the accessibility service. |
| Screen color picker | Read the color of a screen pixel. |
| Screen ruler | Measure positions and dimensions on screen. |
| Decibel meter | Measure ambient sound using the microphone. |
| Text editor | Create and edit text. |
| Reflection | Inspect fields and methods using reflection. |
| Class analysis | Inspect a specified class. |
| Timestamp conversion | Convert between timestamps and calendar dates and times. |
| Stream player | Play media from a network URL. |
| My Music | Play local and online music, manage playlists, edit tags and embedded lyrics, use the equalizer, mini player and widget. |
| My Videos | Video playlists, favorites, recently played, search and folder library. See 4.15. |
| Audio toolbox | Convert, trim, merge, change speed, normalize loudness and edit tags and covers. |
| Edit image | Crop, rotate, flip and resize. |
| Image tools | Base64, compression, conversion, slicing, QR codes and barcodes, PDF creation, stitching, batch processing, SVG and EXIF. |
| Crypto Box | Find encodings, ciphers, hashing, TOTP/HOTP, JWT, key conversion and RSA/ECC inspection in Tool center (5.1). |
| Browser | Browse in WebView with tabs, bookmarks, user scripts, resource detection and page saving. |
| Device info | Search specs, compare reports, monitor hardware, benchmark storage and run device checks. See 5.11. |
| Battery monitor | Track charging, estimate capacity and compare battery usage. See 5.12. |
| Process manager | Inspect and manage processes within Root or Shizuku permissions. |
| Tool center | Manage sidebar tools and find tools such as Crypto Box even when hidden from the sidebar. |

### 5.1 Tool center and Crypto Box

See **5.16 Plugin center and third-party development** for installation, switches, sidebar access and SDK downloads.

Open Sidebar → Tools → Tool center to search by name, browse categories and manage sidebar visibility. You can open a tool here even when it is hidden in the sidebar.

Search for Crypto Box or browse Basic encoding, Classical ciphers, Hashes, Modern encryption or Analysis. You can add Crypto Box to the sidebar from the management page.

1. Choose a tool. Options include Base64/32/58, Base85/91, HEX, URL, Unicode, Morse, A1Z26, ROT13/47, text reversal, Caesar, Vigenère, Atbash, rail fence and Bacon ciphers, HTML entities, binary, MD5/SHA/CRC32/HMAC, AES/DES/XOR, TOTP/HOTP, JWT parsing, signing and verification, PEM/DER/JWK conversion, RSA/ECC key inspection, text statistics, hash identification and character frequency.
2. If a Parameters field appears at the top, enter the requested shift, rail count, AES/DES/XOR key or passphrase, Base32 secret for TOTP/HOTP, JWT `algorithm:key` or target key format.
3. Type or paste into Input and tap Run. You may leave the TOTP timestamp or HOTP counter blank.
4. Review Output. Copy the result or send it back to Input for another operation.

- All algorithms run locally. The app does not upload your input.
- AES/DES ciphertext starts with `NPBOX1:`. Paste the entire ciphertext and use the original passphrase to decrypt.
- Parsing JWT reads only the header and payload and leaves the signature unchecked. Signing and verification use `algorithm:key` with HS256, HS384 or HS512.
- Convert public or private RSA/EC keys. DER output is Base64 text and JWK uses standard JSON fields.
- TOTP and HOTP use Base32 secrets. TOTP defaults to 30 seconds and the HOTP counter starts at 0.
- Reserve MD5, SHA-1 and DES for study, legacy compatibility or CTF exercises. They are unsuitable for protecting real data.
- XOR outputs hex. Supply hex ciphertext for decryption.

### 5.2 Slicing images

Open Sidebar → Tools → Image tools → Split image.

1. Choose an image from the gallery or files. Tap Replace to switch images later.
2. Choose Grid or By pixels.
3. For a grid, choose 2×1, 1×2, 3×1, 1×3, 2×2, 3×3 or 4×4, or enter columns and rows. Drag lines in the preview to adjust them.
4. In pixel mode, enter tile width and height. Leave a dimension blank or enter 0 to keep that axis intact.
5. Choose the original shape or 1:1, 4:5, 3:4 or 16:9, optionally reverse numbering to match the main screen, then select JPEG, PNG or WebP and quality.
6. Tap Pack as ZIP for one archive or Save separately for individual files.

- Output defaults to the `image` subfolder of the NP folder. For a file named photo, expect `photo_split.zip` or numbered files such as `photo_01.jpg`. JPEG is the default.
- The original stays unchanged.
- Create 2 to 100 tiles at once, with up to 30 rows and 30 columns.
- Use the completion message to locate the output.

### 5.3 QR codes and barcodes

Open Sidebar → Tools → Image tools → QR code / Barcode.

**Generate a code**

1. Choose Text, URL, Wi-Fi or Contact.
2. Enter text or a URL. For Wi-Fi, enter the network name, password and encryption type. For contacts, enter name, phone, email and organization.
3. Text and URL support QR Code, Code 128, EAN-13 and Code 39. Wi-Fi and contacts use QR codes.
4. Tap Generate and check the preview below.
5. Tap Save to store the image in the NP folder’s `image` subfolder.

**Read a code**

1. Tap Select image to scan and pick an image from the gallery or files.
2. Find the result below and tap Copy to copy the text.

- EAN-13 accepts only 12 or 13 digits.
- Wi-Fi passwords may be blank. Choosing No password omits the password from the code.
- Scanning happens locally without uploading images. Try a sharper image or a tighter crop if recognition fails.

### 5.4 Storage analysis

Open Sidebar → Tools → Storage analysis. For an ordinary local folder, use Storage analysis in the top menu or long-press the folder → Tools → Storage analysis.

Type a path in the folder picker or return to the internal storage root. Toggle hidden files at the bottom. In Large files, exit selection mode and tap Main list to open the results as a temporary list in the dual-pane manager. This leaves files in place.

1. Choose a folder. The file list fills in the current folder. At a volume root, Android/data or Android/obb, this only sets the scope. A full scan waits for you to start it.
2. Choose whether to include hidden folders, count recycle bins and include Android/data and Android/obb. All three options start off.
3. Tap Start analysis. You can stop at any time and review the items already scanned.
4. The top shows total size, free space, file and folder counts, elapsed time, category shares and a folder map. Below, switch between categories, folders, large files and empty folders.
5. Tap an item to open its folder, locate it in the file manager, copy its path, view details or delete it. Long-press for multiple selection and batch deletion. Deletion follows Recycle Bin settings.
6. On return, open Previous result. The app suggests rescanning if folder contents have changed.

- By default, large files are at least 10 MB. The list shows up to 50 of the largest.
- On Android 11 and later, without Root or Shizuku, Android/data and Android/obb are marked restricted and excluded. Enable access and rescan to include them.
- Missing, inaccessible or unreadable folders appear separately and do not count toward totals.
- If the results are truncated, scan a smaller subfolder for a complete list.
- NP and MT bins appear separately. You can restore items from the NP bin. The MT bin is read-only.

**Storage cleanup.** Once analysis finishes, open **Storage cleanup** from the top-right menu. Review duplicates, old APKs and unfinished downloads. Choose what to keep in each group, then check the list before moving items to the recycle bin. Similar photos are for comparison only. Recycled files still take up space until permanently deleted.

### 5.5 Batch metadata editing

Open Sidebar → Tools → Metadata batch or search in Tool center.

**Modification times**

1. Select a folder to include its subfolders and files recursively.
2. Set one absolute time or shift times forward or back by minutes, hours or days.
3. Preview the plan to confirm the file count, then start the operation.

**Image EXIF**

1. Choose images.
2. Clear GPS only or all metadata. Optionally keep Orientation.
3. By default, copies go to a specified folder. You can choose to overwrite originals before starting.

- Creation times stay unchanged.
- EXIF editing supports JPEG, PNG and WebP. HEIF and AVIF are view-only. Removing all metadata skips motion photos and reports them.
- Overwriting originals cannot be undone. Back up first.

### 5.6 GIF tools

Find GIF tools in Sidebar → Tools → Tool center, or open a GIF in the image viewer and tap Edit.

- Info shows canvas dimensions, frame count, duration, average frame rate, loops, delay range and file size.
- Extract a range of frames as a PNG sequence in a ZIP with delays.txt for the original timing.
- Create a GIF from images. Set frame delays, looping and output width. The images share a common canvas before encoding.
- Choose a compression preset, then adjust width, frame rate, color count, dithering and sharpening. A two-pass palette reduces color shifts.
- Speed and loop changes alone update timing without re-encoding or changing file size. Reverse playback requires the FFmpeg plugin.
- Choose the frame rate and video quality when converting to H.264 MP4.

Creation, compression, reversal and video conversion require the same FFmpeg plugin as the audio and video tools. The app offers to download it if missing. Reversal loads all frames into memory, so compress very large GIFs first. Run FFmpeg tasks one at a time.

### 5.7 VNC Remote Desktop

Open Sidebar → Tools → VNC Remote Desktop. Change its visibility in Tool center.

**Managing servers**

- Add or edit a server’s name, address, port, VNC password and View only setting. Toggle password visibility in the field.
- Discover servers advertising VNC on the LAN or add one manually. The username identifies the account in the list. Advanced options include adaptive quality, a wake-up MAC address and an UltraVNC repeater ID. Direct connections can reconnect automatically.
- To connect over SSH, keep the destination VNC address and port. Enable SSH tunnel and enter the SSH host, port and username separately. Supply a password or private key when prompted. SSH credentials are used once, so reconnect manually if the tunnel drops.
- Tap a device to connect. Long-press to edit, delete, create a home screen shortcut or move to a group. Green means online and gray means offline. Totals for all, online and offline devices appear at the top.
- Open the top-right menu → Manage groups → New group. Tap a group heading to expand or collapse it. The app remembers this state. Long-press the heading to manage the group.
- Deleting a group normally returns devices to Ungrouped. Selecting Delete devices in this group too permanently removes their local profiles and passwords.

**Backup and migration**

1. Choose Export all configurations in the top-right menu. The backup includes groups and their expanded or collapsed state.
2. Use a backup password of at least six characters. Leaving it blank and confirming creates a plain text file. Anyone who gets it can read the server addresses and saved VNC passwords.
3. On the other device, open the top-right menu → Import from file. For encrypted backups, enter the original password. Import merges groups, skips duplicates and reports counts.

**Session controls**

- The collapsible toolbar offers Fit to screen, orientation (automatic, portrait or landscape), View only, Send clipboard, Reconnect and Disconnect.
- Choose the input method, shortcut keys or PC keyboard. In landscape, open the keyboard or precision mouse from the right-hand bar.
- Tap to left-click, drag one finger to select text or drag objects, and long-press or tap with two fingers to right-click. Swipe two fingers vertically or horizontally to scroll. Pinch to zoom. An attached mouse supports right-click and the wheel.
- Set the orientation and remote OS for this server and customize shortcuts to show the desktop or switch windows. In portrait, tap the keyboard on the bottom bar to type or open Actions to adjust gestures. Changing the remote resolution affects everyone sharing the desktop.

VNC itself supports unauthenticated access or VNC password authentication. Server credentials are encrypted locally. Connect only to trusted servers.

### 5.8 Browser and downloader

- **Folder uploads.** When a site asks for a folder, select it and check the file count before confirming. Hidden files are included. The limit is 1,000 files and 16 levels of subfolders. Compatible sites receive relative paths. If the site shows only filenames and some names repeat, cancel and upload in separate batches.
- Start playback on a page in the built-in browser. Open media detection, select the loaded audio and tap Play. Choose the music or video player. If the list is empty, check that the page has started loading media.
- Set an HLS quality limit in downloader settings. It applies to media detected in the browser and manually entered URLs. You can override it per task.
- For a complete video, turn off Allow missing segments. If a task fails, keep the downloaded segments and retry to fetch only the missing ones. Skipping segments may leave gaps in the merged video.
- User scripts support some GM APIs and cross-origin requests. Review requested permissions and enable only trusted scripts.

### 5.9 Web layouts, file transfers and userscripts with APK MCP

1. Start the service in Sidebar → Tools → APK MCP. Connect your MCP client to the address on the phone. If browser tools are missing, check Tool groups in MCP settings.
2. Ask the client to open a URL or attach to the current tab and approve the request on the phone. By default, access covers only the current tab and pages of the same origin. Switching tabs, leaving the browser, five minutes of inactivity or tapping Stop AI control ends access.
3. Try asking, “Check this page at phone, tablet and desktop widths. List the sizes that need horizontal scrolling and include previews.” Test 1–8 sizes at once. Each size reloads the URL, so choose a page that can be loaded repeatedly.
4. Capture the full page or a region for details. The longest side can be set up to 8192 pixels, with at most 8.4 million pixels per image. Emulation of pixel ratio, language, time zone and color scheme depends on system WebView support.

If the connector creates a new MCP session for each call, pass the `browserSessionToken` returned by the latest `start` or `attach` on each subsequent browser call. The original session can omit it. Anyone with the token and access to the service can control the approved tab. Keep it out of messages and web pages. A new start, release, or five idle minutes invalidates it.

**Approval.** Before an upload, download, script test or script change, review the site and the action. The client gets the current `origin` from `np_browser_session` with the `status` action. Once you approve, it sends that `origin` and `confirm=true` with the request.

**Upload files or a folder** (`np_browser_upload`)

- Ask the assistant to locate the file input or its label. The client uses `snapshotId` and `ref` from the latest snapshot. Take a new snapshot with `full=true` to find hidden inputs.
- Select 1–100 local files or a single folder. Folders can contain up to 1,000 files including hidden files and 16 levels of subfolders. Each upload is limited to 32 MiB in total. Files outside the MCP root require approval on the phone. For `BROWSER_UPLOAD_FAILED`, check paths, sizes, accepted types and whether the site allows multiple files.
- Some sites upload immediately. `selected=true` means the files were selected. Check the page for progress or a receipt before pressing Submit.

**Download attachments** (`np_browser_download`)

- Try asking “Download the report on this page and tell me its final name and location.” Use a direct URL, link or download button with the current sign-in session. Downloads go to the MCP root by default. Set `dir` to use an existing shared storage folder. Cross-origin HTTP(S) downloads require full browser access.
- Regular downloads return a task ID and a planned path. Look up the ID in `np_download_list` for progress and the final name. Same-origin Blob files up to 8 MiB return the saved path directly. After `BROWSER_DOWNLOAD_FAILED` or a timeout, check the queue and destination before retrying.

**Check and manage userscripts** (`np_browser_script`)

- Start with `template` or view installed scripts with `list`. Use `check` to validate syntax, metadata and matching rules without running the code. Use `test` to run it once on the live page without installing it. The script must match the current URL and require no privileged APIs or external dependencies.
- Approve source access, test runs, installation, updates, enabling, disabling and deletion on the phone. Install only trusted scripts and reload a regular tab afterward. Use the latest `id` and `revision` to update, enable, disable or delete a script. For `BROWSER_SCRIPT_FAILED`, refresh the list and check the revision, name conflicts, syntax and permissions.

**Allow full access to the built-in browser** is off by default. Enabling it lets every connected MCP client read, capture and operate signed-in pages across sites. The file and script approvals above still apply. Use it temporarily in a trusted environment and turn it off in MCP settings afterward.

### 5.10 Running Python locally or through APK MCP

Python is provided as a separately downloaded extension pack (player.normal.python). Typing `python` in the terminal prompts for it, or you can install and check for updates in Terminal settings → Extension packs → Python extension pack. The pack is signed with the same certificate as the main app and its sha256, package name, version and signature are verified before installing; it requires no storage permission. The interpreter depends on the running NP Manager build. The 32-bit build uses Python 3.11 even on a 64-bit system. Pack v1.0.2 bundles pip and ensurepip: run `pip`/`pip3` (or `python -m pip`) in the terminal to install or remove third-party packages.

Terminal settings → Extension packs also offers the FFmpeg extension pack and the Terminal tools pack (TermEx, player.normal.termex). Once installed, the terminal provides GNU Bash 5.3 and BusyBox (ash, coreutils, grep, sed, awk, find, xargs, tar, unzip, wget, vi and 200+ more applets); since v1.0.2 `wget` is GNU wget with HTTPS and certificate verification (`busybox wget` still supports http/ftp only). Opening the terminal without TermEx prompts to install it; once cancelled it is not prompted again automatically, and you can install or check for updates any time in Extension packs → Terminal tools pack. Long-press an extension item for details or uninstall. Installing the FFmpeg extension pack makes the `ffmpeg` command available in the terminal; APK MCP calls the same pack with `np_ffmpeg_run`, where `args` is passed as an exact argument list and paths with spaces are supported.

In Extension packs, tapping an uninstalled item shows the install prompt; tapping an installed item checks for updates. When an update is available, the dialog shows the new version, package size, release date and changelog, with Later, Ignore this version or Download and install. Python, FFmpeg and TermEx packs use the same certificate verification and require no storage permission. Long-press an item to view its status, package name, version, signature check, size and native library folder, or uninstall it; after uninstalling, related terminal and MCP features are unavailable until it is installed again.

| NP Manager architecture | Built-in version |
| --- | --- |
| 32-bit (armeabi-v7a, x86) | Python 3.11 |
| 64-bit (arm64-v8a, x86_64) | Python 3.13 |

Open Sidebar → Tools → Terminal emulator for a local terminal. SSH sessions use Python on the remote server.

In local and SSH terminals, use font settings to import a TTF or OTF file. A failed import keeps your current font. You can switch back to the system monospace font.

1. Run `python --version` to check the version.
2. Enter `python` or `python3` for interactive mode. Type `print(6 * 7)` to see `42` and `exit()` to return to the shell.
3. Run `python "/sdcard/Download/hello.py"` at the shell prompt. Substitute your script path and quote paths or arguments containing spaces.

**Through APK MCP**, the client calls the same interpreter with `np_python_run`. A missing or untrusted extension pack returns `PYTHON_UNAVAILABLE`; install or update the Python extension pack in terminal settings first. If the tool is missing, enable Shell and Python under APK MCP → Settings → Tool groups, then refresh the client’s tool list. This also enables shell command tools.

**Git via APK MCP**: use `np_termex_run` with `program="git"` and `args=["-C","/sdcard/My Repo","status","--short"]`. Replace the path with a local repository accessible to the app. Set `confirm=true` only with explicit approval for each command. Save credentials in the Git form and use an HTTPS URL or HTTPS remote. Only `clone`, `fetch`, `pull`, `push` and `ls-remote` reuse saved credentials, scoped to the HTTPS host and port. Run the command directly or after `-C <directory>`. HTTP receives no app-saved credentials. Never put tokens in arguments, URLs or logs; `--password=`, `--token=` and separate-value forms are rejected (`INVALID_ARGUMENT`) with configuration guidance. When credentials are missing or invalid, Git commands return `ok=true` and a non-zero `exitCode` with `data.credentialRequired=true` and `data.credentialHint`. For repositories on shared storage such as `/sdcard`, Git may report dubious ownership because the directory belongs to another UID (especially when pushing to a local bare repository); keep repositories under app-private storage or set `safe.directory` in the terminal home Git config. If an older TermEx pack lacks Git (`TERMEX_UNAVAILABLE`), update it in terminal settings. Automatic reuse requires one identified HTTPS target. Use `-C` with an absolute directory for named remotes. Unknown options and multiple targets skip automatic credentials. Authenticated commands using app credentials disable hooks and redirects.

**Terminal plugins via MCP**

Enable a trusted plugin and open **Manage permissions** in its details. Grant MCP access to each required command. Terminal access is separate. Grant access again after updates or reinstallation. Check the package and status with `np_terminal_plugin_list`. After reviewing the arguments and input, call `np_terminal_plugin_run`, for example `{"command":"node","args":["--version"],"confirm":true}`. Optional `stdin` supplies text. Use `cwd` for a shared directory such as `/storage/emulated/0/project` if the plugin supports it and has file permission. The plugin runs under its own permissions. Never send secrets. Use `async=true` and `np_verify_status` to poll or cancel. Disconnecting does not undo file changes. If startup is blocked, tap the notification to return to NP, approve any system prompt and keep NP in the foreground. Check the previous result before retrying. MCP commands cannot use the shared folders in section 5.16.

**Through APK MCP**, clients run Bash or BusyBox with `np_termex_run` from the Terminal tools pack: `program` defaults to `bash` and can be `busybox` or an applet such as `awk`, `sed`, `grep`, `find`, `tar`, `unzip`, `wget` or `vi`; `args` are exact argv tokens for the chosen program. A missing or untrusted pack returns `TERMEX_UNAVAILABLE` and only posts an on-device install notification (no Activity opens automatically). Long commands accept `async=true` and can be polled or cancelled via `np_verify_status`. The FFmpeg pack works the same way through `np_ffmpeg_run`; a missing or untrusted pack returns `FFMPEG_UNAVAILABLE`.

For Linux commands through MCP, see 5.15 for `np_linux_run` requirements, arguments and job status.

Scripts can access files available to NP Manager. Run only trusted scripts. Before each MCP run, review and confirm the code or script path and arguments.

### 5.11 Device info and device check

Open Sidebar → Tools → Device info. Search across categories and hold a row for its explanation and source. Model-based specifications such as chip process, RAM and flash may vary by configuration. Camera and codec details depend on what Android reports.

- Hardware monitor samples once a second in the foreground. Pause to inspect the last 60 seconds of core frequencies, memory, temperature and system load.
- In the display test, tap to switch solid colors and hold to exit. Trace several fingers across the screen to test touch. Display refresh rate and app frame callback frequency are shown separately. Sensor tests include a compass, a level and live readings.
- Open Memory and storage to run the storage benchmark. Leave at least 192 MiB free. The test uses a 64 MiB temporary file in the app cache. Inspect sequential and random read/write charts and compare the last ten runs. Caching may affect reads.
- In Device report, tap Compare JSON and select a complete JSON report previously exported here (up to 2 MB). Check changed, added and missing fields. Live readings vary over time. Some network details are only shown on this device.

Device check covers dead pixels, touch, sensors, storage, speaker, earpiece, microphone, vibration and camera. Tap an item to begin and mark it as passed, faulty or skipped on the right. The sound meter asks for microphone access when you start measuring. Leaving Device check clears the results. Open the report first to save or share a full-page PNG or offline HTML file.

### 5.12 Battery monitor

Open Sidebar → Tools → Battery monitor or use the Device info menu. Positive current flows into the battery, negative current flows out. Estimated battery power uses voltage and current and cannot tell you the charger output.

- Choose a 30-second quick test, a three-minute stability test or continuous logging. Unplug before a sleep drain test. Stop background logging from the notification. Drag on a chart to inspect values, pinch to zoom and double-tap to reset.
- Full charge capacity estimation works without Root if the device reports valid charge readings. Enable continuous logging. Each session must charge for at least five minutes and gain at least 30 percentage points. After three qualifying sessions, the median is compared with design capacity to estimate capacity retention.
- Open system battery usage from the ranking page. For in-app details, enable Root or Shizuku file access in Settings → Startup and restart NP as prompted. Apps sharing a UID are grouped. Process energy estimates use CPU time. Services show activity records only.

### 5.13 Batch video compression and conversion

1. Select one or more videos, hold the selection and choose Tools → Video compression and conversion. Both preview and export require the FFmpeg plugin. Install it when prompted.
2. Choose quality, bitrate or target size. A target size requires a known video duration and either AAC audio or no audio. Adjust resolution, frame rate, sharpening and noise reduction.
3. Tap Preview 5 s and drag the divider to compare with the original. Pinch to inspect details. In a batch the preview and estimate apply to the first video. Preview again after changing settings. The final size may differ.
4. Choose an output folder and export copies. Transcoding keeps one video track and at most one audio track. Subtitles are omitted. Keep the originals until you have checked the results.

Media tools retain metadata where supported. Trimming and speed changes also adjust the timing of supported embedded lyrics.

### 5.14 Remote servers through APK MCP

APK MCP adds a Remote servers (SSH/SFTP) tool group, disabled by default. Enable it manually under APK MCP → Settings → Tool groups and refresh the client’s tool list.

- `np_remote_profiles` lists saved SFTP network storage and terminal SSH profiles with their usable ID, host, port, username, authentication method and host-key trust status. Passwords and private keys are never shown.
- `np_ssh_exec` The default is /bin/sh. Use shell=bash for Bash syntax. A failed cwd exits 125. Ask for consent before confirm=true. Sync runs up to 50 seconds, async=true up to 10 minutes. Poll np_verify_status by jobId, reuse stdoutOffset and stderrOffset for new output or pass cancel=true. Check cleanupScope and cleanupVerified after timeout. Children may survive and later steps may be skipped. Check effects before retrying. Queued jobs keep status=running with queued=true and live queuedMs. Poll the same jobId and cancel only after execution starts. Shell commands report timeoutMs and maxOutputChars clamped to the supported range. With cleanupScope=shell even ordinary children may survive.
- `np_sftp_delete` Standalone rm also uses SFTP. Verify both see the same filesystem. Use an absolute path and recursive=true for directories. dryRun only checks offline. After consent set confirm=true and open NP Manager to approve within 90 seconds of preview. Sensitive paths, links, patterns and compound deletion scripts are blocked. Limit 512 entries and depth 16. Poll for deleted, missing and failedPath. Partial deletion cannot be rolled back. Use least privilege and avoid concurrent changes. Shell scripts retain the rights of the remote account. Check result.ok even for done jobs. Device refusal returns declined and expiry returns approval_timeout. Client cancellation returns CANCELLED. Inspect error.diagnostics.deleted and verify any unconfirmedPath via np_sftp stat. Never replay deletion automatically.
- `np_sftp` List directories, inspect metadata and read files over read-only SFTP. Relative paths start at the profile’s initial directory or the login directory if unset. Read 1–524288 bytes (default 65536). NUL or invalid UTF-8 triggers Base64. Use encoding=base64 to force it. Check encoding and truncated in the result. SSH host key rules apply. Reads accept only regular files or links to them. Pipes, sockets and devices are rejected. Start at byte offset and pass nextOffset as offset while truncated is true. For binary files request encoding=base64 and decode each page before joining. Virtual file size may be a lower bound. Directory listings default to 200 entries, clamp the limit to 1–1000 and return limitApplied and clamped.
- The first connection records the host fingerprint. Later changes are rejected.
- Remote tools operate on real servers. Use them only in a trusted environment with SSH/SFTP profiles that point to the intended server.


#### Local text pages and versions

Local text pages use np_apk_continue with workspaceId=local_file. Use targetVersion (raw bytes) for overwrites, appends and line edits, textTargetVersion (normalized decoded text) for match edits. editable indicates general editability. lineEditable and textMatchEditable indicate line and match modes.

### 5.15 Linux extensions (distributions, desktop and Docker)

**Start with Alpine** for a Linux shell, packages or a graphical desktop. Choose Docker to run containers or Compose projects. You can install either one independently. They have separate system disks and packages, with a dedicated folder for exchanging files.

#### Install and start

1. Open Sidebar → Tools → Terminal emulator. On the bottom shortcut bar, tap **☰ → Linux environments**. Swipe the bar sideways if necessary. **Help** works offline. Tap **Online manual** for this chapter.
2. Tap **Alpine Linux (PRoot)** or **Linux VM · Docker**. Follow the installation prompt, return here and tap again. You can also install or check for updates under **☰ → Settings → Extension packs**.
3. Wait for the prompt in the new session. Run each example in the indicated Linux session. The regular Android terminal and SSH sessions use their own environments.

Requires Android 7.0 or later. You do not need to root your phone. Alpine supports 32-bit and 64-bit ARM and x86. Docker appears only in a 64-bit ARM or x86 build of NP Manager. A 32-bit app on a 64-bit phone will still hide Docker.

#### Installing and switching distributions

Open **Linux environments → Manage distributions**. Select Debian 12, Ubuntu 24.04 LTS, Kali Linux Minimal, Arch Linux or Void Linux and tap **Download and install**. Install Lightweight Linux (PRoot) if prompted. The list depends on the architecture of your NP build.

Open **Download sources** from the distribution menu or installation prompt. Auto-detect samples the built-in sources in parallel and uses the first source to return a valid sample. Some sources are third-party mirrors. Choose **Official source only** to avoid them. In **Custom**, enter up to 8 full HTTPS file URLs, one per line. Edit or delete lines and save. Only the saved URLs are used in this mode. Settings are separate for each distribution and architecture. Failed transfers switch sources and resume where supported. The file must match the size and SHA-256 in the catalog.

Select an installed distribution and tap **Open terminal** for a new session. **Set as default** marks it with a star and puts it on the Linux environments panel. Select Alpine Linux in the same list to switch back. Each distribution has its own files, packages and backups. Back up before reinstalling or uninstalling, as either action removes that distribution’s files and packages.

#### Initial options and registry mirrors

- **Alpine packages** start unchecked and can be combined. OpenJDK 17 (JRE) runs Java programs without javac. Configure and start Nginx after installation to serve web pages. The desktop bundle includes Openbox for windows, TigerVNC for connections and xterm for commands. Skip these for a basic shell and install later as needed.
- **Docker Hub mirrors** can probe public mirrors at startup, use a custom list or connect directly to Docker Hub. Enter up to 16 trusted HTTPS addresses, one per line, with only a host and optional port. Replace the example `https://mirror.example.org:443` with your own address. Omit repository paths. This port is independent of the phone's web port. After updating the Linux extension to 0.3.4, restart the VM to keep using your disk. Test the list without saving. At startup in automatic mode or when saving automatic or custom settings, the first valid index wins. Other sites remain available as backups.
- **Share files with Android** uses a fixed folder. Grant file access and reopen Alpine or restart Docker (extension 0.3.3 or later). Put a file in `/sdcard/NP/Linux` and run `ls /mnt/shared` in Linux. Deletions affect both sides. Disk backups exclude shared files.

#### Check Alpine

On first launch you can leave all packages unchecked and tap OK. Enter each command on a separate line in Alpine.

```sh
cat /etc/alpine-release
pwd
echo $((6 * 7))
```

Expect the Alpine version, the initial directory `/root` and `42`. Root inside PRoot grants no extra privileges on Android. Type `exit` to close the session. Files in `/root` persist between sessions.

Connect to the internet and run only the commands you need.

| Task | In Alpine | Check |
|---|---|---|
| Install Git | `apk add git` | `git --version` |
| Install the Java 17 runtime | `np-setup java` | `java -version`. This package omits the compiler. |
| Install Nginx | `np-setup nginx` | `nginx -v`. Configure and start the service separately. |
| Add desktop packages | `np-setup desktop` | Return to Linux environments and tap Open desktop. |

#### Connect to the desktop

Tap **Open desktop**. Confirm the first download of Openbox, TigerVNC and xterm. You can pause and resume it. The built-in VNC viewer connects automatically without asking for an address or password. If you closed the dialog, tap Open desktop again.

Closing the viewer can leave the desktop running. Tap **Reconnect to desktop** to return. If an established connection drops unexpectedly, the viewer retries up to three times. Save your files and tap **Stop desktop** when finished.

#### Serve a page with Docker

Choose **Linux VM · Docker**. Keep local port `18080` or choose another free port from 1024 to 65535. The VM uses 1.5 GiB of RAM and a 4 GiB disk that takes up space as you write to it. On first boot let the disk finish initializing. Wait for `Power off: exit` and the prompt.

Run `docker ps` and `docker compose version`. A table with just the headers means the engine is responding with no running containers. In the **Docker terminal**, run this example with internet access to download the image.

```sh
docker run -d --rm --name np-web -p 8080:80 nginx:alpine
```

Return to Linux environments and tap **Open local web page** under Docker to see the Nginx welcome page. You can also copy the address and open it in another browser on the same phone. The default is `http://127.0.0.1:18080/`. The panel shows the actual port you chose.

The shortcut appears whenever the VM is running. To load the page, a container must serve HTTP on VM port `8080`. The command above maps that port to container port `80`. Keep `8080` in the command even if you change the phone port.

With Docker extension v5 or later, open **Containers and resources** to see VM uptime, memory and disk usage, running containers, images and port mappings. Tap **Refresh** for a new snapshot. If the command channel is busy, wait for the current task to finish. A container mapped to VM port `8080` over TCP has a shortcut to open its local page if it serves HTTP.

- If the page fails to load, check for `8080->80/tcp` in the port mappings. Tap **Logs** next to the container for its standard output and errors. Each snapshot shows the last 100 lines, limited to the final 32 KiB. Tap **Refresh** to read again or long-press to select text. Logs written only to files inside the container will not appear here. Check for passwords or tokens before sharing.
- **Restart a service**. Under **Running**, tap **Restart** next to the container. Check its name and confirm. Wait for the service to come back up before opening its page.
- **Port conflict**. If the VM port is unavailable, check **Running** for another container using `8080`. Changing the port on the phone cannot resolve a conflict inside the VM. Check whether it is safe to stop the other service first.
- **Outdated list**. If the command completed but the list did not update, tap **Refresh** to check the state before restarting again. Refresh first after a timeout or if the container is missing.
- **Start a stopped container**. Tap **Stop** and confirm. Under **Stopped**, find the container you kept, tap **Start** and confirm. It starts with its existing settings. If it exits again, return to **Stopped** to check its logs.
- The `np-web` example uses `--rm`. Docker deletes it when you tap **Stop** or run `docker stop np-web`, so it will not appear under **Stopped**. To run it again, repeat the `docker run` command above.
- Check `docker ps` and stop any other containers before typing `exit` or tapping **Shut down**. Running containers prevent shutdown.
- If downloads fail, open **Linux environments → Docker Hub mirrors** while the VM runs. Check automatic, custom or direct mode. Use `np-mirrors list` to list mirrors. Use only trusted sources.

#### Back up, move and restore

1. Wait for commands to finish and close all terminal sessions for the distribution. For Alpine, also stop the desktop. For Docker, shut down the VM.
2. Open **Linux environments → Backup and migration**. Choose the environment if prompted and tap **Back up disk**. Each environment keeps one local backup. A new one replaces it. On a new device, you can import before installing the distribution. Select it under **Manage distributions** and choose **Backup and migration**.
3. Choose **Export local backup** and save the file outside the app. Alpine uses `alpine.npalpine.gz`, Docker uses `guest.raw.gz`. Other distributions use filenames ending in `.nplinux.gz`. Uninstalling NP Manager or clearing its data deletes both the private environments and local backups. A failed export may leave a partial file. Retry with a new name.
4. Install the matching extension on the destination. For PRoot, choose the same distribution and NP Manager CPU architecture as the backup. **Import as local backup** replaces the backup only. **Restore disk** overwrites the current environment. Export any data you need first.

Backups may contain passwords, keys and project files. Protect them and import only trusted files. If space runs low, keep the original backup, free some space and retry.

#### Run commands through APK MCP

Call `np_linux_distros` with `{}` to check `installed`, `available` and the optional `version` for each distribution. Set `environment` to `alpine`, `debian`, `ubuntu`, `kali`, `archlinux`, `void` or `docker`. Changing the terminal default leaves the MCP default at Alpine. For `LINUX_DISTRO_NOT_INSTALLED`, install locally or use MCP.

Call `np_linux_sources` with `{"environment":"ubuntu"}` to see the size, saved bytes and active hosts. Custom paths stay private. Use `np_linux_manage` with that environment, the latest `targetVersion` and `confirm=true` after consent.

- `action=probe` returns the first valid sample and its time without waiting for slower sites. `action=configure` saves settings. For `mode=custom` supply 1 to 8 complete HTTPS file URLs in `urls`. The `auto` mode includes third parties. The `official` mode uses only the original. Selecting either through MCP clears the custom list.
- `action=install` requires an absent system. Pass the returned `jobId` to `np_verify_status` for progress and the final `result.ok`. To cancel, pass `cancel=true` in the same session. Once the job ends, read sources again and submit the installation again to resume when supported.
- `reinstall` and `uninstall` erase the guest files. Back up, close active terminals and separately approve `confirmDeletion=true`. Manage Alpine and Docker as before.

For Docker Hub mirrors, start the VM and pass `{"environment":"docker"}` to `np_linux_sources`. Use the same environment, current `targetVersion` and approved `confirm=true` with `np_linux_manage`. Only `probe` and `configure` apply. Custom mode accepts 1 to 16 trusted HTTPS origins. Saving auto or custom settings contacts those sites. Direct mode (`official`) skips the test.

Select `np_linux_run` in your client. Check the environment and full command before confirming. The following JSON goes into the tool arguments. The default starts in Alpine at `/root` and initializes the filesystem on first use. Docker requires extension 0.3.2 or later and a running VM. Commands run in the VM. Use `docker exec` to enter a container.

**Files persist. Each call starts in `/root`.** Changes made with `cd` or `export` last only for that invocation. Group dependent steps in one `sh -c` script.

Grant NP file access and reopen Alpine or restart the Docker VM (sharing requires extension 0.3.3 or later). Android’s `/sdcard/NP/Linux` maps to `/mnt/shared`. Edits and deletions affect both sides. System backups exclude these files. Move existing local files out of the guest mount point first. Android may restrict `/proc/loadavg`. Do not assume `/sdcard` or `/data` is mounted.

On stock Alpine, `df -h` reports root storage. Use `df -h /root` for a specific path. The original `/bin/df -h` and `df -a` scan Android mounts and can report many missing paths.

**Use the share for data.** Alpine uses a PRoot mapping that is absent from `/proc/mounts` but may appear as a `bind` in `/proc/self/mountinfo`. Even if `df -h /mnt/shared` reports `can't find mount point`, sharing may work. Read a known file placed there from Android to verify.

Only in the Docker VM, check `grep ' /mnt/shared 9p ' /proc/mounts`. The 9p mount uses `rw,nosuid,nodev,noexec`. Add `-v /mnt/shared:/data:ro` before the image name for read-only container access. The bind inherits `noexec`, so even `chmod +x` cannot enable direct execution. In both environments, copy trusted programs to a private Linux directory before running them.

Call `np_linux_vm_status` with `{}` to check status without starting Docker. If `supported` and `extensionAvailable` are true and `state=off`, ask the user to start Docker in Local terminal → Linux environments. For `LINUX_VM_NOT_READY`, check `error.diagnostics.state`. An `off` VM may leave a stale socket (`commandSocketPresent=true`). For `running`, wait for the command channel. For transitional states, wait and check again. Once running, verify with `program=pwd` and `args=[]` after confirmation.

All distributions and Docker share one global `np_linux_run` lock across sessions and synchronous and asynchronous calls. A Docker job can block Alpine commands. For `LINUX_BUSY`, check `error.diagnostics.occupant` or query `busy` and `occupant` using the status tool. Wait for the command to finish before backing up, restoring, replacing or removing its distribution.

To check the Alpine version, pass

```json
{"environment":"alpine","program":"sh","args":["-c","cat /etc/alpine-release"],"confirm":true}
```

To list running containers, pass

```json
{"environment":"docker","program":"docker","args":["ps"],"confirm":true}
```

Pass exact `args` tokens. Use `sh -c` for scripts. Check `exitCode` and truncation flags. Allow up to 30 seconds synchronously or 600 seconds with `async=true`. Poll or cancel with `np_verify_status`. Cancellation leaves writes and running containers in place.

For long operations add `"async":true` and save the returned `jobId`. If the connection times out in the background, reopen NP Manager and call `np_verify_status` with that ID and `includeResult=true`. Check the result before resubmitting a command that changes data. Timeouts and cancellation do not undo writes.

#### Troubleshooting

- **Missing menu**. Check the NP Manager version, Android version and app architecture. If the extension is unavailable for download, wait for its release.
- **ptrace denied**. Some systems and emulators block PRoot. Reinstalling packages rarely helps. Use a device that allows PRoot. Docker runs in a separate VM with different requirements.
- **Port in use**. Start Docker on another local port such as `18081` and change the browser URL accordingly.
- **Interrupted desktop download**. Resume the download. If it fails again, run `np-setup desktop` in Alpine to see the error.
- **Desktop stops updating after switching back**. Wait for the viewer to refresh automatically. On a slow connection this can take about 30 seconds. If Retry appears, tap it once. You do not need to reinstall the desktop.
- **Empty list after a container action times out**. Tap Refresh and check the container status and logs before retrying. If the list is too large, run `docker ps -a --filter name=np-web` in the Docker terminal. Replace `np-web` with your container name.
- **MCP stops responding after switching apps**. The system may suspend NP Manager and the VM even while the service notification is visible. Bring NP Manager to the foreground and keep it open. After reconnecting, call `np_verify_status` with the original job ID. If you received no ID, check the container or target file before running the command again.

### 5.16 Plugin center and third-party development

**First installation.** Open **Tool center → Plugin center → Plugin store**. Browse and check for updates without signing in. Sign in to NP to download or update. Check the author, signature and permissions. When you return to NP after installing or reinstalling a plugin, NP asks whether to enable it. Choosing Later or going back leaves it disabled. You can enable it in Plugin center at any time. Routine updates keep your previous choice. To locate an action, search by file extension and check the menu path in its details. Review any changed permissions or actions after an update.

**Find plugin actions.** For an installed plugin, tap **Entry points** in the store to return to Plugin center. Once enabled, tap **Entry points** in the plugin details to see its actions, file types or translation languages. Long-press a matching file and tap **Plugins** at the bottom of the menu. The button appears when there are actions or relevant notices to show. Some plugins also support **Open with**. In **Open with**, search by action name or plugin package name.

**Refresh and sort.** Pull down in Plugin center to refresh. Tap Sort to order by name, package, installation date or last update. Open an installed plugin and expand **Plugin information** or **Permissions and signature**. The store description and usage guide appear when available. You can also uninstall an installed plugin from its store page.

#### Enhancement models

Open **Tool center → Plugin center → ⋮ → Enhancement models**, or search for **Enhancement models** in **Feature search** in the sidebar.

- View local models and models exposed by enabled plugins. Filter by installed, update available or processing to check storage use and progress.
- Tap the main button or open the model’s menu. Download, update, import, delete and settings depend on the plugin. For imports, choose a compatible package as described in the plugin guide.
- If a model for 离线抠图 or 选图检索 is missing, check that the plugin is installed and enabled, then check its version. If only settings are available, manage the model there.

**Optional plugins.** Check the store for availability. Enable each plugin in Plugin center after installing it.

Long-press a file or select several, then open Plugins. Available actions depend on the file type.

- **选图检索**　The Visual Search plugin uses Chinese descriptions to find pictures or scenes in the first 18 seconds of an MP4. Import the model first. Video search also requires FFmpeg.
- **离线抠图**　The Offline Cutout plugin extracts the foreground after model import. Refine edges manually and save a transparent PNG copy.
- **图片放大 3 倍**　The 3× Image Upscaler plugin compares standard resizing with optional model enhancement and saves a PNG copy.
- **短录音降噪**　The Short Recording Denoiser plugin lets you compare original and processed audio and save a mono WAV copy. Requires FFmpeg.
- **段落检索**　The Passage Search plugin finds keywords in selected UTF-8 text files. Import an optional model for semantic search in Chinese.
- **文件类型识别**　The File Type Identification plugin reads file headers offline. An optional Magika model suggests types for small files.
- **APK 对比解读**　The APK Comparison plugin breaks down one APK by size or compares entry sizes and compression methods across two APKs to explain size changes.
- **日志归组与解读**　The Log Analysis plugin groups repeated Java and Kotlin exceptions across files and shows likely causes, troubleshooting tips and original lines.
- **DeepSeek Translate.** Enable the plugin and enter your API key in its settings. Tap **Translate** on selected text or **Automatic translation** for AXML or ARSC resources. Choose DeepSeek below the dictionaries. If missing, check whether plugins are paused and the engine is enabled under **Visible actions**. Online requests send text to DeepSeek and are billed by usage. From plugin version 1.0.1, a single short label such as “Save” can reuse a translation for 10 minutes without a new request if the text and language direction match. Saving or deleting the key or ending the plugin process clears the cache.
- **Offline OCR.** Long-press an image or PDF and choose **Plugins → Offline OCR**. Copy the recognized Chinese or English text or save it as TXT or a searchable PDF. Offline OCR now recognizes selected regions in images and PDF pages, masks sensitive details in screenshots and improves recognition of mixed Chinese, English and digits. Version 1.3.1 shows built-in model versions and storage use.
- **Offline subtitles.** Install the FFmpeg extension. Long-press audio or video, tap **Plugins** and choose SRT, VTT, LRC or multiple formats. For speech and English songs, import the Vosk ZIP for your language without extracting it. In plugin 1.3.0 or later, choose Mandarin and enable song mode to switch to SenseVoiceSmall. Download `model.int8.onnx` (about 228 MiB), then import the ONNX model in the plugin. Import once for offline reuse. Keep the plugin in the foreground during recognition and review the result before saving. Offline Subtitles 1.3.1 lets you import and remove individual speech models in plugin settings.
- **Resource QA.** Select **Check resource folder** in Tool center and choose the Android project’s `res` folder. Alternatively, long-press XML or ZIP files and start the check under Plugins. Review missing or empty translations and placeholder errors, then export a JSON report.
- **Node.js terminal.** Requires Android 11 or later. Allow `node` and `npm` separately under **Manage permissions** in plugin details. Open a new local terminal and run `node -v` and `npm -v` to verify the installation.

**Publishing agreement.** Read and accept the agreement for each submission or update. Confirm your distribution rights and disclose permissions, network use and data handling. Cracking, bypassing licensing or payment, account theft, malware and unauthorized data collection are prohibited. NP records the accepting account, time and version of the agreement. Administrators must have permission and accept for each APK. Submissions remain subject to review, rejection or removal.

**Signing terminal plugins.** Sign the APK with your own key. One APK can include several commands and native tools for multiple architectures. Keep the package name and signing key and increase versionCode for updates. Both official and third-party market plugins run under their own Android identities. Commands require user authorization. Only extensions loaded directly by NP require the NP signature.

**Third-party terminal commands.** Enable the plugin, then open **Manage permissions** in its details to grant terminal and MCP access separately. Or tap **Enable all** in either view and review the list to grant both access to visible commands. Hidden commands and Android file permissions stay unchanged. Open a new local terminal and try nphello hello | npupper with the sample. Commands run under the plugin’s own permissions. Use pipes or redirection for files. Never send secrets through arguments or standard input. Tap again to revoke access and grant it again after updates. SSH and Linux guests are excluded. See 终端插件.md in the SDK. If the system blocks startup, tap the notification to return to NP, approve the prompt and wait for the command to continue.

**Working directory.** With the plugin’s own storage permission, supported plugins can follow the current directory in a local terminal. In a readable shared folder try `npcopy a.txt b.txt`. Each call uses the new folder after cd. Private NP directories are excluded. Without access use pipes or absolute paths where supported.

**Full access (Android 11+).** For a terminal plugin declaring All files access, tap the all-files setting in its details or File permissions in the command prompt. Verify the app in Android settings and turn on access. Enable the command separately in NP. The file sample accepts absolute paths, e.g. npcopy /sdcard/Download/a.txt /sdcard/Download/b.txt. It refuses to overwrite existing files. Run npcopy --access to check.

Only trust apps you know. The whole plugin can read, change, delete or upload shared files even when no command runs. Disabling it, revoking a command or updating does not revoke Android access. Open the all-files setting in plugin details to turn it off in system settings. This grants no access to other apps’ private directories, Root or Shizuku.

**Share a specific folder.** Enable the plugin, then open its details → **Manage permissions → Share NP file access**. Choose a supported action or local terminal command and a local or configured network folder. Selecting a file only shares that file. Folder grants are separate and do not apply to text selections, translation, plugin settings or MCP calls.

- Access defaults to read-only. You can separately allow creating files, creating folders, appending to existing files and deleting files. Access includes subfolders and deletion cannot be undone. Prefer a working folder. Sharing a whole volume excludes `Android/data` and `Android/obb`. Select restricted folders separately. NP must already have access.
- A plugin can create folders one level at a time, create a log and append entries without repeated prompts. Appending changes existing files and is available only for regular files on ordinary local storage. Grant it only to trusted plugins. To add permissions, revoke the previous grant and grant access again.
- A persistent folder grant lets a plugin keep writing logs beyond five minutes. The channel closes when the plugin returns, the host is destroyed or the local terminal command ends. One-time folder access, selected file inputs and outputs sent to NP for saving still expire after five minutes.
- A one-time grant covers the next call to that action within 5 minutes. For repeated use, select **Allow until disabled or updated**. Tap **Revoke** next to a grant in **Manage permissions** to withdraw it. Manage the plugin’s Android permissions separately.
- For example, a converter can read originals and create new files without permission to delete. NP refreshes the file list after saving results. Automatic refresh after using the system Save as dialog requires plugin support.

**Search for plugins.** In **Plugin store → Discover**, enter part of a plugin name, author nickname or package name. Tap **All** to the left of the search box and choose **Name**, **Author** or **Package name** to search only that field. Tap the filter icon at the top to open **Advanced filters**. Combine a name, author nickname, package name and category. Results must match every field you fill in. Tap the summary to edit the filters or × to return to regular search. Scroll down to load more results. Changing filters returns you to the top. Tap an author in the details to see their published plugins and × to clear the filter. Sort by featured, new, updated, downloads or rating. Account verification is separate from the official signing badge. Check Android version and CPU requirements before installing.

**Ratings and reports.** Sign in, open a published version and tap **Rate** to give it 1–5 stars. Ratings contain no public text comments. Use **Report** to describe an issue privately to moderators. Leave out personal details. Each account can rate and report a version once each. Authors cannot rate their own plugins.

**Permissions and debugging.** In Plugin center, tap the top-left filter (All by default) and choose **Permissions** to see one-time sharing, sensitive data and elevated declarations. Open **Manage permissions** in plugin details to change visible actions, folder access and terminal or MCP command grants, or go to Android settings to check system permissions. Revoking NP access does not revoke all-files access in system settings. Enable Developer mode in the top-right menu under Preferences to copy diagnostics. Enable recent activity separately. Include usage and changes in submissions. The SDK includes new_plugin.py, nine tool samples and terminal examples. See README.md.

**Check an APK offline**　The updated kit includes plugin_doctor.py. Set JAVA_HOME and ANDROID_HOME and run `python plugin_doctor.py plugin.apk --release` in the kit directory. For upgrades add `--previous old.apk` to check the package, version code, signing certificate and added permissions. Omit --release for debug builds. Test the result in NP.

**Filter by installation source**　Choose **Install source** from the filter at the top left to see counts and filter by plugin market, local APK, direct NP download or unknown source. Select All to reset. The list and details show the current installation channel separately from the official or third-party signing badge. Installing an APK from a file counts as local even if the same build is listed in the market. Checking for updates never changes the source. Older or external installations without reliable records show Unknown source.

**Check an installed version.** Open plugin details and expand **Permissions and signature** to inspect the certificate. NP checks the installed APK against store builds for all architectures using the package name, signer and version code. Missing information gives **Not verified by the market**. If the APK differs from the listed version, check its source first. The author badge verifies the account. The Official label depends on the signature.

**Trust updates.** Only for a trusted source, select **Permissions and signature → Trust future versions of this plugin**. Updates with the same package name and signer skip the market verification prompt. New permissions and broader actions still need approval. Clear the option to restore prompts.

**Updates for installed plugins**　When updates are available, clear the search, switch to All and tap Updates at the top of the list. Tap the version line with a red dot to review changes before installing. Choose **Review needed** to check changes in access. When checking for updates, leave the checkbox empty for a one-time check or enable checks when opening the center. Checks send NP the package names of installed official and third-party plugins, including local and disabled plugins. You can disable automatic checks in Preferences. Automatic checks run at most once every six hours for unchanged plugins. You can check manually at any time. Indicators can show cached results for up to 24 hours. After an interruption, check again within 24 hours to review remaining matching versions. Pull down in the updates list to check again.

**Installation or update failed.** Check the package and reason in the dialog. If Android reports success but NP cannot verify the version, signature or APK, pull down in Plugin center and check the installed version and source before reinstalling. For a failed installation, check the install permission and free space. If removal fails, uninstall the plugin in Android app settings. Closing the message does not retry the operation.

**Interrupted updates and removals**　If a batch update stops, return to Plugin store → Check for updates and confirm the remaining items individually. When a check finds a removed version, the plugin center and its details retain a warning for that signed version. Delisting does not uninstall the plugin or revoke Android permissions. Tap the removed version in the updates list to revoke its NP access.

**Plugin store.** In Tools → Plugin center, browse categories or search by name, author nickname or package. Blue Official identifies NP-signed releases and entries in the built-in extension catalog. Orange Third-party identifies independently signed plugins, even after approval or upload by an administrator. Stop if signatures differ. Review the release notes, signer and file digest before downloading. NP checks the APK before the system asks you to install it. Enable the plugin in Plugin center.

**Downloads.** You can browse and check for updates without signing in. Sign in to download a plugin or its update. Each account counts once per plugin across devices, architectures and versions. Offline availability depends on the plugin and action.

**Updates.** With your confirmation, the store sends only the package names of installed standalone plugins to NP and compares versions and signatures locally. Read the changes and check permissions. External releases may not appear here.

**Developer Center.** Sign in and open **Plugin center → Developer Center**, or use the top-right menu in the store.

- Open **Author verification** in the top-right menu. You need a nickname, at least one published plugin and no violations. Enter a bio and reason for applying. GitHub and website links are optional. Details are for review only. Return here to check the result or reapply after reading the rejection reason. Verified authors get a badge on all plugins and priority in recommendations and review. Every release still requires review. The signature determines official status.

- **My submissions** lists review status. Open a version to check its submission ID, submission time, decision and any rejection reason. Removed versions also show when they were taken down.
- **On device** matches installed plugins to your submissions by package name and signature. Tap **Edit** to mark installed plugins you have yet to submit. Marks are local to this account on this device. They do not submit plugins or grant access.

**Submit a plugin.** Sign in and set a nickname. Tap the upload icon at the top right of Discover, or go to Developer Center → My submissions and tap Submit plugin. Choose a signed APK you have permission to publish (up to 50 MB). NP checks the APK size, structure, signature, package, version, entry activity and plugin XML on your device. If a check fails, nothing is uploaded. Long-press the reason to copy it, fix the APK and select it again. NP looks up the published listing by package name and submits only the checked copy. Set `marketDescription`, `guide` and `changelog` in the plugin XML to prefill the form. Bind the notes to this build with `changelogVersionCode`. Missing descriptions and optional guides can come from an older published build with the same package and signer. Release notes never carry over. Tap a section to edit it. Local edits are restored for the same account, package, signer and version code, then cleared on successful submission. Confirm the agreement each time. Cancel and reselect to change files. Platform review is still required. Enter a name, category, description and release notes, including for the first release. The APK, nickname, description and notes become public on approval. Keep the account, package and signer, and increase versionCode. The current release stays available during review. The SDK README explains default R8 keep rules and Release checks. If no confirmation arrives, check your submissions before sending the same package again.

**ABI variants.** Each signed APK must be at most 50 MB (50,000,000 bytes). Split large native libraries by ABI. Long-press the first file and select up to five standalone APKs for one release. Match the package, signature, version, minimum Android version, permissions and actions. One universal APK is optional. Dependent splits are unsupported. Complete one form and personally accept the publication agreement. A single submission is created after all uploads pass. See the SDK README for a working example. Every update needs review. A rejection leaves the previous release available. Approval replaces it and removes old APKs, so keep backups. Only a compatible file is downloaded. All variants share a download count and resumes do not add to it.

**Authors.** NP-signed releases display 吹牛儿. Other authors use public nicknames. Login matches and likely contact details are masked. The market does not return login names or member IDs. Keep personal data and secrets out of APKs, certificates, screenshots, descriptions and release notes.

**If your session expires during submission**, sign back in with the same account from the open form. Check the nickname and draft, then tap Send. Signing in never sends the draft automatically. Cancelling sign-in keeps the form open. Switching accounts, failing to verify the account or closing the form discards the draft and its temporary APK. For a group upload, keep the form open and tap Send again after reconnecting. The server keeps completed APKs for 15 minutes after the last complete file. Retry checks the receipt first. It returns the original submission number if available, skips complete APKs and restarts a partial file. After expiry or a service restart, all files may need to be sent again. If you closed the form or a single APK upload was interrupted, check My submissions before selecting files again.

**Check the source first.** Third-party plugins are independent Android apps signed by their authors. Store review cannot guarantee safety. Sideloaded APKs may be unreviewed. Check the download source and requested permissions before installing. Compare the package name and SHA-256 certificate fingerprint with the values published by the author through a trusted channel. Names and icons do not prove identity. NP checks the package, version and matching NP signature for official extensions.

1. Plugin center appears in the sidebar by default. You can also open it from Tool center → Utilities or the top-right menu in Tool center. Long-press Plugin center in the tool list to toggle Add to sidebar.
2. After installing a v1 plugin APK, return to NP. Expand **Permissions and signature** in the prompt and check the source and permissions before tapping **Enable**. If the prompt is missing or you chose **Later**, refresh Plugin center and tap the plugin name to enable it. Select the actions you need under **Visible actions**.
3. In a standalone plugin’s details, choose Disable to keep it installed or Uninstall to open Android’s confirmation dialog. Use Pause standalone plugins to suspend official and third-party plugin actions without losing settings. Built-in extensions are managed separately. Pausing, disabling or uninstalling cannot recall shared data.
4. NP asks before sharing a file or selection. Plugins may save or upload it. Cancel if it contains sensitive information. Files are shared as one-time read-only streams without paths or adjacent files. Review and confirm a proposed text replacement. If the document or selection changes, select again. You can undo the change and decide when to save.

Tap the safety notice at the top to expand or collapse it. To hide it, open the top-right menu → Preferences and clear **Show safety notice at the top**. Prompts still appear when enabling a plugin or granting access.

**Official extensions**. Tap an extension for its features, installed version and release notes. Bundled notes are available offline, even before installation. Refresh checks release information without installing or updating anything.

**Plugin appearance**. Compatible versions of NP and the plugin use the NP light or dark mode when opening an action or settings. On older hosts the samples follow Android. Reopen the plugin after switching modes. The SDK README covers `isNpNightMode()` and `themeForMode`.

#### Check, try and troubleshoot plugins

- **Before installation** choose **Check and install plugin APK** in the top-right menu of Plugin center and select one signed APK (up to 256 MiB). You can cancel while reading. The report distinguishes a new installation, a same-version reinstall and an update. Review the package, version code, signing certificate SHA-256, declared permissions and entry points. Check added permissions before enabling again. Declared permissions may not have been granted. Long-press a field to copy it or tap the copy icon for the full report.
- **Verify the downloaded file** by pasting the **APK file SHA-256** published for that release through a trusted channel into the optional field below the report. Use 64 hex digits in either case, optionally grouped with spaces or colons. An invalid value or mismatch blocks installation. Check the source and version, then download again if needed. Leaving the field empty skips comparison. The certificate fingerprint identifies the signer. A matching file hash does not establish trust in the code. Tap Install and confirm in the system installer. After a first installation, return to NP and choose whether to enable the plugin.
- **Installed but missing**. Select All, clear the search and refresh. Open Unrecognized plugins or choose Missing a plugin? in the top-right menu. Tap a package for the failed check and guidance. Copy the report for the author or search for the package under All. Unrecognized entries cannot be enabled or launched.
- **Package absent from diagnostics**. NP can report only candidates returned by Android. Check that NP and the plugin use the same user or work profile and the app is enabled in Android. Select the original APK in Check and install plugin APK. Inspection does not install it automatically. If the plugin is listed but an action is missing, check pause, enablement, action visibility and file type.
- **Find a plugin** by name, package or author. Search actions by name, ID, menu path or usage notes. Dotted extensions match exactly. For example, `.js` excludes `.json`. Search for `.json file_tools` to find JSON actions in the Plugins menu, or `.apk` for APK actions. Combine a package, extension and location. For example, `np.sample.json .json file_tools` finds the JSON Helper action in Plugins. Matching actions show their menu path and visibility. If there are no results, tap Show all to clear the query and filter. After rotation you can resume a search or continue editing Visible actions. Changes stay in draft until confirmed. If the plugin changes, review its actions again.
- **Open a search result** to see details. If the plugin is disabled, review its identity and permissions, then enable it. Select hidden or pending actions in Visible actions. After enabling or saving, tap the highlighted action to try it. Searching, enabling and choosing actions do not launch the plugin or send it files.
- **Filters and switches**. Use the top-left filter to see standalone plugins by status. Review needed lists outstanding actions and their changes. Tap an action to locate it in the details. Even if the plugin was disabled during an update, new actions and expanded access still need individual approval after you enable it. The switch disables immediately. Review details to enable. Pause standalone plugins in Preferences and tap the banner to resume.
- **Try an action** in the details panel. Tools open directly. File actions require picking files and granting access. Enter test text to preview selection actions without editing a document. Tap a hidden entry to manage visibility. Long-press a field or action to copy it or use Copy all.
- **Missing actions** can be explained by enabling **Show unavailable plugin actions** in Preferences. Long-press the selected files and open Plugins. If at least one extension matches, tap the unavailable action to check single-file restrictions, the number of mismatches and whether the plugin or entry is disabled. Tap Plugin center to locate that action. With file plugins installed, selecting more than 100 files shows one limit message. Folders, archive entries and the recycle bin are excluded.
- **Choose again** reopens the system picker after an invalid selection from plugin details or the tool center. NP rejects the entire selection without sharing files. Confirm access after picking again.
- **Call history** is off by default. Open Call history in the top-right menu and tap Enable, or turn on Keep the last 50 calls in Preferences. The 50 most recent entries are shared across third-party plugins. Only time, package, version code at invocation, action ID, entry point, file count and status are kept locally. Names, paths, selections and results are excluded.
- **Troubleshoot one plugin** by opening Call history in its details. It covers that package across versions. Select Issues only to see launch errors, timeouts, invalid responses and plugin errors. Tap for guidance or long-press to copy diagnostics. Check the package and version before sharing. Older rows may lack a version code. Returned to NP can include cancellation. Confirm the result in the plugin.
- **Clear history** removes only entries in the current list after confirmation. Clearing issues for one plugin keeps its other entries and all other plugins’ records. Turning history off clears all entries.

#### Download the SDK or install a plugin

**[Download the NP plugin SDK v1 (ZIP)](https://normalplayer.top/np/np-plugin-sdk-v1.zip)**. The button at the top of this page downloads the latest kit. Export plugin SDK and samples in the top-right menu of Plugin center saves the copy bundled with your NP version. Extract the entire project including the hidden `.agents` directory.

- To use an existing plugin, get a signed APK from a trusted author, transfer it to your phone and tap it in the file manager. If needed, allow this trusted source to install apps temporarily. Return to NP in the same Android user profile and enable the plugin.
- To develop or try the samples, build APKs from the source project. ZIP and AAR files cannot be installed as apps. All four samples open from NP and have no launcher icons.

**Create a plugin**. Start in the independent `starter` module and keep all four samples for reference. Match action IDs in `starter/src/main/res/xml/plugin.xml` and MainActivity. Choose a stable applicationId in starter/build.gradle and sign your own releases. Your AI assistant can read AGENTS.md and .agents/skills/np-plugin-dev/SKILL.md.

**Check and try**. The build checks the entry activity, IDs, extensions, multiple selection and output declarations. Run `:starter:checkPlugin` to check sources separately. Verify the signed APK in Plugin Center and test the actual features. Search for SDK, an action ID, a location or a file extension such as .json.

**Text tools**. Enable `np.starter.text`, open Trim whitespace in details, enter `  abc  ` and tap Test. Confirm access and check for abc and 7 → 3. You can copy the preview. Only the editor can change a document. Use non-sensitive test text up to 32768 UTF-16 units. Select TXT, MD or JSON files and long-press → Plugins → Count file bytes to create size.txt. The combined input limit is 64 MiB.

#### Build and install

Open the folder containing `settings.gradle` in Android Studio. Use JDK 17 or 21 and install Android SDK Platform 34, Build Tools 34.0.0 and Platform-Tools in SDK Manager. First sync needs internet access. Run the first line below in Windows PowerShell or the second on macOS/Linux, from the project root.

```text
.\gradlew.bat :starter:assembleDebug :samples:assembleDebug
sh gradlew :starter:assembleDebug :samples:assembleDebug
```

Install any of the APKs below manually or with ADB. For USB debugging, confirm your computer’s fingerprint. For wireless debugging on a trusted LAN, use `adb pair PHONE_IP:PAIRING_PORT`, enter the code when prompted, then use `adb connect PHONE_IP:CONNECTION_PORT` if needed. The connection port is on the main Wireless debugging screen. With multiple devices add `-s SERIAL` after adb in each command.

```sh
adb devices -l
adb install -r starter/build/outputs/apk/debug/starter-debug.apk
adb install -r samples/build/outputs/apk/json/debug/samples-json-debug.apk
adb install -r samples/build/outputs/apk/report/debug/samples-report-debug.apk
adb install -r samples/build/outputs/apk/workshop/debug/samples-workshop-debug.apk
adb install -r samples/build/outputs/apk/translator/debug/samples-translator-debug.apk
```

After editing, rebuild and update with the same signing key. Routine updates keep your enabled and hidden actions. Disabled plugins stay disabled.

**Missing an action after an update?** Look for a one-time reminder when returning to NP or check Plugin center. New actions, changed locations, more file extensions or new multi-select support require review. Other approved actions remain available. Open the plugin → Visible actions. Pending actions appear first. Check the menu path, new extensions, multi-select and file or folder output. Select an action to show it or choose “Keep hidden and dismiss reminder”. Leave both boxes clear to keep it hidden and pending, even after disabling and enabling the plugin. Confirm to save or cancel to discard your changes. You can show hidden actions here later. A different signer or entry component, a reinstall, downgrade, new Android permissions or missing upgrade history requires checking the source, signature and permissions before enabling again. Each file or selection request still requires consent.

For a signature conflict, use the original key or a separate test applicationId. Uninstalling can erase app data.

#### Test the actions

**Translation plugins**

Use a version of NP that supports translation engines. Enable a trusted plugin in Plugin center. Tap the translation action in its details to try it without changing the default. Build `:samples:assembleTranslatorDebug` and install `samples/build/outputs/apk/translator/debug/samples-translator-debug.apk` for a small offline dictionary.

Select text in the editor or reader and choose Translate. System translation is separate. In ARSC or AXML translation mode, select entries and choose Auto translate. With no selection the current list is used. Pick a third-party engine and the source and target languages. Engine settings opens the plugin’s own configuration. If an engine is disabled or removed, choose another explicitly.

Check the package, languages and text count before sharing. NP sends the texts and languages without the APK, paths or built-in credentials. A plugin may retain or upload the texts. Avoid sensitive data. Split jobs above 10000 entries or 2097152 UTF-16 units. Each entry is limited to 32768 units. A single approval covers all batches. Skip translated entries to keep existing translations. Unmatched entries remain unchanged. Cancel on the progress screen. Cancellation, timeout, disabling the plugin, mismatched counts or damaged placeholders discard the entire job. Review before saving. See `translation_engine` and `translateBatch` in the SDK README.

| Sample | In NP | Expected result |
| --- | --- | --- |
| JSON `np.sample.json` | Tool center → Third-party plugins → Format JSON, enter `{"a":1}` | Indented JSON |
| JSON | Long-press one .json file → Plugins, or Open with → Preview JSON | Read-only preview after consent |
| JSON | Select JSON in an editable document outside comparison mode → More → Format JSON | Only the selection changes after confirmation. Undo is available |
| Offline translator `np.sample.translator` | Auto translate → Translation engine → EN/ZH | Auto → Chinese translates `Hello` to 你好 |
| APK `np.sample.report` | Tap an APK → Function → APK Features → Uncompressed size | Report by entry type |
| File workshop `np.sample.files` | APK Features or long-press ZIP or multiple JPGs → Plugins | APK metadata, resources, annotated copy, ZIP index or PNG files |

**Finding actions**. Details and Show entries list the full path for each action. Tap an APK, choose Function in its information window, then search for Uncompressed size in APK Features. APK Features and the Plugins list use text only.

**Saving results**. JSON Helper and APK Report can return reports. File workshop can produce a new file or folder with subfolders. Approve new output types in Show entries after an upgrade. Choose Save with NP, review the name, size and text or file list preview, then select a writable folder. You can edit the name. Confirm the suggested new name if there is a conflict. New hosts allow up to 1 GiB per call depending on space, with at most 256 entries and eight levels. Previews may be shortened. Restart after cancellation, timeout or disabling. The plugin receives no access to the destination.

**File workshop**. Build and enable workshopDebug. Tap an APK you built → Function → APK Features → Export APK resources to save the manifest, resource table and selected images. Add a note to a new APK writes assets/np-note.txt into a copy. Repacking invalidates the original signature and may affect alignment. Check alignment and sign before testing installation. Long-press a ZIP or select several small JPGs → Plugins to create a ZIP index or static PNG files. Attach the debugger to np.sample.files and set a breakpoint in WorkshopActivity.runAction. When you save the generated APK in the original folder and NP recognizes it, you can open the signing screen. Check the file and key before confirming.

**Protecting originals**. Save as preserves existing files. Ordinary local files may offer Source folder. Android 8 and later may offer a separate confirmation to back up and replace one fully read original with a matching extension. An existing .bak or changed original stops replacement. Use Save as instead. NP can offer signing for recognized APKs saved to the source folder. Only modify files you are authorized to change. Never share signing keys with plugins.

**Image and video plugins**. Long-press the image preview or open the video player’s More menu, then choose Plugins to process the current file. Enable the plugin in Plugin Center first. Supported preview entries are checked by default. In plugin details, open Visible actions to turn off the file menu, image preview or video player independently. Confirm to save. Turning off the action itself hides it everywhere.

**Add a file action to Tool Center**. In plugin details open Visible actions. Enable the APK, Plugins or Open with action, check Also show in Tool Center and confirm. Try APK information in File workshop. Long-press the action under Third-party plugins in Tool Center to add it to the sidebar or desktop. Select files and confirm read access each time. Clearing Also show in Tool Center leaves the original menu action available. Editing a document still requires a selection in the editor.

**Copy reports and troubleshoot**. In File workshop 1.1, choose Copy all before saving APK information. Text previews show up to 32 KiB. Truncated or filtered previews cannot be copied in full. Updated plugins can report input, limit, read or processing errors. Copy diagnostics from the error dialog or long-press an entry in the optional call history. Diagnostics contain the package, action ID, entry, file count and status without file names, paths or contents.

**Settings and shortcuts**. Use Plugin settings in the details of a supported, enabled plugin. JSON Helper offers compact formatting. Long-press a standalone plugin in Tool center to add it to favorites, the sidebar or the home screen. Shortcuts are unavailable while paused, disabled or hidden. Recreate them after reinstalling.

On a host with multi-select support, install JSON Helper 1.3, select two .json files and long-press → Plugins → Preview JSON. Check all names before granting access. The plugin shows each file name and its contents in order. The Plugins list uses text-only rows. Multi-select requires a file_tools action declaring multiple="true". All selected files must match, up to 100 files. Folders and mixed unsupported types hide the action. Older plugins still work with single files.

Authors can set `icon="file"`, `icon="code"` or `icon="chart"` on an action in `plugin.xml`. Other or missing values show a plug. For missing actions check pause, enabled state, Visible actions, extension and selection. JSON files are limited to 32768 bytes in this sample. Selections and replacements each allow 32768 UTF-16 units. Check numbers and duplicate keys before accepting.

#### Breakpoints and logs

1. Select `jsonDebug` for samples. Open the JSON tool in NP and stay on the input screen. Set a breakpoint in `display` in `MainActivity.java`. Use **Attach debugger to Android process** to connect to `np.sample.json` and tap Format.
2. To catch startup, exit the sample, check that no other debugging task is active and run both commands below. Break on the first statement in `MainActivity.onAction`. Trigger the action from NP and attach when the plugin waits.

```sh
adb shell am force-stop np.sample.json
adb shell am set-debug-app -w np.sample.json
```

Use `adb logcat -v time -s NpPluginDemo:D` to see Debug action IDs. `action=selection` confirms entry into the selection handler. For APK analysis use `reportDebug` and `np.sample.report`. After a five-minute timeout, start again from NP.

**Run `adb shell am clear-debug-app` after debugging or cancellation.** If the app still waits, run `adb shell am force-stop np.sample.json` and reopen it from NP.

#### AI assistance and publishing

The kit includes Chinese guides `快速入门.md` (quick start), `调试与排错.md` (debugging) and `AI开发示例.md` (prompts). Open the full project in your assistant and try this request.

> Read README.md, AGENTS.md and .agents/skills/np-plugin-dev/SKILL.md. Adapt the JSON sample to remove duplicate lines offline, preserving order and line endings. Return a proposed replacement only. Give the APK path and install and debug steps. Test refusal, cancellation, confirmation and undo.

Publish with your own applicationId, increasing versionCode and release key. Check the certificate SHA-256 with `apksigner verify --print-certs plugin.apk`. Publish the fingerprint, permissions and data use. No NP key is required. Never share keys or passwords with AI.

### 5.17 Gallery

Open Gallery in Tool center. Photos and videos are grouped by capture date by default. Jump to a year or month, pinch to resize the grid or use search and favorites. Long-press a file to select several items for batch actions or locate the original.

Pin or hide albums in Albums. Hiding removes an album from the list and leaves its files in place. Choose Restore hidden albums to show it again. Set a photo as its album cover or restore the default cover.

## 6. Settings

Open Sidebar → Global → Settings or use Settings in the main screen’s top menu.

### 6.1 Startup

- Request root access to use Root for file operations.
- Use Shizuku to access protected folders.
- Customize the path to the `su` command.
- Install Shizuku opens the official Shizuku site.
- For each pane, start in the home folder or the last visited path.

### 6.2 Appearance settings

- **Interface style** defaults to Classic. Select **Frosted glass** or **Liquid glass** to choose a background image. Both styles let you adjust brightness. Frosted glass adds panel opacity controls. Liquid glass adds tint density and edge refraction controls. Confirm to save the background and settings separately for each style. **Reset** affects only the current preview until you confirm.
- On Android 8 and later, **Match app icon to system theme** controls the launcher icon separately.
- Hide Feature search and Smart folders in the sidebar or File basket and File history in the top-right menu individually. Turning off **Enable file basket** hides all basket entries and disables drag-to-add. Your list returns when you enable it again.
- Let night mode follow the system dark theme.
- Choose the theme color.
- **Language**. Choose Automatically detect to follow the system or select one of 15 languages in menu order.

Chinese, English, Portuguese, Russian, Turkish, Vietnamese, Finnish, Japanese, Korean, Spanish, Indonesian, Arabic, Persian, German and Ukrainian.

- Set file list size and the maximum number of lines per file name.
- Show folder aliases.
- Show custom folder badges.
- Show Git in the top menu: when off, the top menu no longer offers Git, but Git repositories can still be opened from the folder tools. See 2.14.
- **Show folder backup in the top-right menu** — Enabled by default. Turning it off only hides the menu entry. See 2.18.
- Adjust the bottom toolbar’s lower margin.
- Show bookmarks in the sidebar: when enabled, tap Bookmarks in the sidebar to expand or collapse the list; swiping up from the bottom toolbar still opens the complete bookmarks panel.
- Items hidden in NP lets you restore multiple items at once. See 2.7.

In either glass theme, choose a material preset before adjusting gradients and opacity. Check text contrast in light and dark modes. The launcher icon defaults to the light style and retains existing theme preferences.

In Settings, open Sidebar shortcut positions. Place Feature search, Smart folders and the file basket independently at the top of the sidebar or in the Tools section. For shortcuts in Tools, use Tool center to show or hide them and drag to reorder.

### 6.3 Network storage

- Load image and video thumbnails.
- Load only over Wi-Fi.
- **Thumbnail read limit** caps the size of each image and the amount read from each video.
- Set a loading timeout.

### 6.4 Text editor

- Open Markdown files in preview by default.
- Open HTML files in preview by default.
- Open TXT files in the reader by default.
- Enable smooth editing mode.
- Compare text side by side, in compact view or as a unified diff.

### 6.5 General

- **List alphabet index** toggles the A–Z navigation bar in My Music, My Videos and the bookshelf list view.
- Show a menu for video files or play them directly.
- Create a `.bak` backup before modifying a file.
- Keep multiple APK backups: when enabled, APK edits are saved as numbered backups `.bak1`, `.bak2`, `.bak3` and so on without replacing existing backups. Create backups must also be enabled.
- Customize the NP folder used as the default working directory.
- Internal storage path only changes where the sidebar shortcut opens. Clear it to restore the system default. If the folder is inaccessible, NP opens the default folder.

### 6.6 Recycle Bin

- Display the bin separately or in the two-pane file list.
- Enable the Recycle Bin.
- Move files to the bin by default.
- Automatically clear old items.
- Show deletion warnings.

### 6.7 APK settings

- Sign APKs automatically.
- Preserve original v1 signature data.
- Generate a V4 `.idsig` file for incremental installation on Android 11 or later. Also enable V2 or V3.
- Align APKs automatically when signing.
- Install APK/APKS/XAPK/APKM with Shizuku.
- Install APKs with Dhizuku.
- Install APK/APKS/XAPK/APKM with Root.
- Confirm the version before installation.
- Customize the installation source and system installer app. You can also long-press Install in the APK info window to pick an installer app, and long-press an app there to set it as the default system installer.
- Show the APK function menu in one or two columns.
- Configure Jar2Dex.

### 6.8 Backup and restore

- **Browser** saves web bookmarks, quick access, desktop and incognito switches, user agent profile, rotation, bookmark order and the option to add bookmarks to quick access. Select file bookmarks separately. Merge keeps local edits for matching IDs and deduplicates folder names and URLs within each folder.
- **Video playlists and favorites** stores references. Merge keeps local items and adds missing videos. Without merge, selected data is replaced. Transfer media separately and keep paths accessible. Local and cloud backups support both categories. Review remembered selections before backup and restore.

Open Settings → Backup and restore for Create backup, Restore backup and Delete cloud backup.

- Creating a backup first chooses where to save it (locally, to the cloud or both), then lets you tick items: app preferences, bookmarks, APK tool settings, default open with, music playlists and favorites, video playlists and favorites, browser, network storage, signing files, VNC profiles, SSH connections and the editor symbol bar. App preferences cover appearance, file lists, search, editors, reading and player options; terminal and editor preferences are included as well.
- Local backups are ZIP files. Backups with network storage, signing files, VNC or SSH data can use a password of at least six characters, or choose No password (unencrypted). Anyone who obtains an unencrypted backup can read server addresses, passwords and key files. Importing an encrypted backup requires the original password.
- Cloud backup requires an active donating user status for the current account. Each account has 2 MiB in total for up to 20 cloud backups. Cloud data may be lost, so keep a separate local backup of important data. When space or the version limit is full, confirm to remove the oldest cloud backup and save the current one.
- Before restoring, you can select Merge with local data to keep bookmarks, default open-with bindings, playlists and tracks unique to this device while updating matching records, saved preferences and same-named APK tool settings. Without merge, selected preferences, bookmarks, open-with bindings and playlists replace current data; APK tool settings only overwrite same-named files. Playlist paths must be available on this device.
- When restoring network storage, VNC, signing files and SSH, connections or devices with the same ID are updated; same-named signing files with different contents are saved alongside instead of overwritten. Uppercase network storage type settings from older versions are also supported.
- Delete cloud backup lists the account’s history. Tick versions to delete them permanently or delete all. Select all only marks items and never deletes immediately. If creating a backup fails, the part picker reopens with your previous selection so you can adjust and retry.

### 6.9 Other

- User manual and official website.
- User agreement and privacy policy.
- Community group and contact information.
- Check for updates, changelog and About.

## 7. Frequently asked questions

### 7.1 Why can’t I see files in Android/data?

Android 11 and later restrict access to Android/data and Android/obb. Try one of these options.

1. Follow the SAF permission prompt when opening the folder.
2. Enable Shizuku file access in Settings.
3. Enable Root mode if you have root access.
4. For an app with an authorized file provider added, use Add storage → Local storage.

### 7.2 How do I give a folder a nickname or alias?

Enable Settings → Appearance settings → Show folder aliases. Long-press a local folder, tap Tools → Set folder alias, enter a name and confirm. Only the displayed name changes. The path stays the same.

### 7.3 Can I recover deleted files?

If you chose Move to Recycle Bin, restore the files from Sidebar → Tools → Recycle Bin. NP Manager cannot restore permanently deleted files or items cleared from the bin.

### 7.4 Why won’t an edited APK install?

- An update must match the installed signature. Sign with the same key or uninstall the old version first. Back up app data before uninstalling.
- If the signature scheme is incompatible, check the v1/v2/v3 options.
- If the APK structure is damaged, start again with the original APK and make sure saving finishes.
- Unsigned output or expired v1 signatures: when editing without automatic signing, the app asks you to sign again; saving and installation inspect the content and reject unsigned or expired-v1 output.
- Check your firmware’s installation restrictions and installer verification settings. Some devices require installation through Root or Shizuku. Failed or timed-out installs now include the original system reason, and low storage is reported before installation.

### 7.5 How do I open a password-protected archive?

Enter the password when browsing or extracting. NP Manager supports password-protected ZIP, 7Z and other formats. For a damaged archive, try Repair archive on a copy.

### 7.6 How can I transfer files from my phone to a computer?

- Sidebar → Tools → FTP service. Connect a computer FTP client to the address shown on your phone.
- Sidebar → Tools → HTTP service. Open the phone’s address in a computer browser. Enable Allow file editing to browse, download, upload, rename, delete, create folders and copy, cut or paste files on the page.
- Sidebar → Tools → LAN transfer. Select a device on the same network. You can also send text.
- Connect a USB data cable and use normal file transfer.

### 7.7 How can an AI assistant analyze an APK?

Start APK MCP and connect a compatible client to the address on the phone. Ask the assistant to inspect app information, resources, layouts, strings, DEX/Smali or supported Flutter/Dart snapshots. Under MCP settings → Tool groups, choose file transfer, storage analysis, folder comparison, batch tasks, the Python/FFmpeg/TermEx extension packs, remote servers (SSH/SFTP, off by default) and browser tools. See section 5.9 for browser access, screenshots, file transfers and userscripts, 5.10 for Python/TermEx/FFmpeg and 5.14 for remote servers; the Help button at the top right of APK MCP has the complete tool reference.

### 7.8 How do I change the language or night mode?

Go to Settings → Appearance settings → Language. Choose the first option, Automatically detect, to follow the system. See section 6.2 for available languages.

Under Appearance settings, let night mode follow the system dark theme, or switch themes from the main screen.

### 7.9 Why are some folders read-only?

Check Android permissions, the scope of the SAF grant, network permissions and whether the file system is read-only. Review the access method, renew the grant or use Root or Shizuku where available.

### 7.10 Which Android versions are supported?

Android 5.0 and later. Features may vary by Android version and vendor firmware.

### 7.11 Why do TXT files open in the editor?

The text editor is the default. Under Settings → Text editor, enable opening TXT in the reader by default, or choose Reading mode in the editor menu.

### 7.12 What are the video gestures?

Double-tap the center to pause or resume, the left to rewind 10 seconds or the right to advance 10 seconds. Swipe up or down on the left for brightness or on the right for volume. Swipe sideways to preview a position. Hold to boost playback speed temporarily (default 2x; choose 2x/3x/4x in playback settings). Pinch to zoom and drag the picture; after zooming, drag with one finger to pan, and double-tap to restore the original picture. Use the top-right menu for subtitles, audio tracks, audio effects and playback settings.

### 7.13 How do I choose a default app for a file type?

Long-press a file → Open with. Long-press a built-in tool or app icon and choose Set as default. Files with that extension will open directly. To change or remove a default, open Help → Manage in the chooser.

### 7.14 How do I import or export a playlist?

In My Music, open the top-right menu → Import playlist and choose an NP playlist file. Long-press a playlist → Share playlist to export as an NP playlist or M3U8. Using a folder as a playlist references its songs and leaves the files in place.

### 7.15 What should I check before editing a database?

Back up the file. If the owning app is running, force-stop it when prompted to avoid overwriting fresh data. SQLCipher databases are unsupported. On exit, confirm saving and, for an archived database, updating the archive.

### 7.16 Why do Baidu Netdisk or Alibaba Cloud Drive logins fail over WebDAV?

These providers lack official standard WebDAV endpoints. NP Manager includes a standard WebDAV client. To connect, first deploy a compatible gateway yourself, then enter the gateway’s address, port and credentials.

## 8. Complete APK tool index

Tap an APK in the file list, then tap Function in the app information window.

| Function | Description |
| --- | --- |
| APK Cloner | Change the package name to install alongside the original. |
| Obfuscate APK | Obfuscate DEX names. |
| General editor | Open the general APK editor. |
| XML translation mode | Translate XML string resources in bulk. |
| Test signature check strength | Evaluate the signature verification logic of your own app. Use it only with authorization. |
| RES resource trim | Remove unused resources. |
| Control flow obfuscation 8.0 | Obfuscate DEX control flow. |
| DEX virtualization | Protect DEX using virtualization. |
| APK DEX2C | Convert DEX to C for protection. |
| APK VM protection | Protect the APK using a virtual machine. |
| APK SO protection | Requires a third-party online service that may be temporarily unavailable. |
| APK DEX2C PRO | Use enhanced DEX2C mode. |
| Sign APK | Sign again with a selected key. |
| Control flow deobfuscation | Attempt to restore the original control flow. |
| RES obfuscation | Obfuscate resource names. |
| RES deobfuscation | Try to undo resource obfuscation. |
| APK pseudo-encryption | Change ZIP encryption flags. |
| Remove APK pseudo-encryption | Restore ZIP encryption flags. |
| Super obfuscation 5.0 | Rename classes and members across DEX files with keep rules. Optional export includes the mapping and a compatibility report with up to 100 unresolved member lookups. Dynamic reflection may need manual rules. |
| DEX string decryption | Decrypt encrypted DEX strings. |
| Encrypt resource files 3.0 | Encrypt APK resources. |
| Encrypt asset file contents | Encrypt resource file contents. |
| APK function extraction protector | Protect functions by extracting them. |
| Inject file provider | Add a provider for access to app data. |
| One-click app protection | Combine several protections. |
| One-click random signing | Sign again with a random signature. |
| APK alignment optimization | Align the APK with zipalign. |
| Data reuse optimization | Reuse duplicate data inside the APK. |
| Control flow obfuscation (milk) | Use an alternative control flow obfuscation method. |
| Modify APK file times | Change entry timestamps. |
| DEX obfuscation dictionary extraction | Extract the dictionary of obfuscated names. |
| DEX deobfuscation | Try to reverse DEX obfuscation. |
| Change package or class names | Replace DEX package and class names in bulk. |
| Split / merge DEX | Split or combine DEX files. |
| View signature | Inspect signature schemes and certificates. |
| Add signature verification | Add signature checking to the APK. |
| Set Entry from original APK | Read entry information from the original APK. |
| Random SourceFile name | Randomize DEX SourceFile names. |
| Decompile XML under RES | Decompile XML files in the res folder. |
| APK string encryption | Encrypt APK strings. |
| Remove debugging information | Remove DEX debug data. |
| One-click functions | Open common one-click actions. |
| Useless one-click function | Open other one-click actions. |

## 9. Feedback and updates

- [Official website](https://normalplayer.top)
- For release notes, open the changelog on the official website.
- To report an issue, open Settings → Other → Contact us or email 2863678687@qq.com.

This manual changes with each release. If the instructions differ from what you see, follow the interface in your installed version.
