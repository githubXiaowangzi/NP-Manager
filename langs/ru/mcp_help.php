
        <!-- ========== Header ========== -->
        <div class="header">
            <h1>Служба MCP в NP Manager</h1>
            <p>Через протокол MCP ИИ-помощник читает, улучшает и дорабатывает APK на вашем устройстве &mdash; для учёбы, исследований, качества и реальной пользы.</p>
            <span class="badge" id="tool-count-badge">Подсчёт инструментов&hellip;</span>
        </div>

        <!-- ========== Part 0: capability guide ========== -->
        <div class="card">
            <h2>Посмотрите, чем это может помочь</h2>
            <p class="intro-lead">
                Одной фразой: <strong>отдайте APK ИИ, говорите обычными словами &mdash; получайте результат.</strong>
                Инструменты MCP покрывают полный цикл «понять &rarr; оптимизировать &rarr; собрать &rarr; подписать &rarr; установить &rarr; проверить»:
                ИИ сам открывает APK на устройстве, читает и улучшает Smali, разметку, таблицу ресурсов, Dex и даже native-библиотеки,
                а после правок подписывает приложение и устанавливает его обратно на телефон, чтобы показать результат. Без декомпилятора и командной строки &mdash; умеете общаться, значит умеете пользоваться.
            </p>
            <p class="intro-lead" style="margin-bottom:10px;"><strong>Что можно сделать одной фразой:</strong></p>
            <ul>
                <li><strong>Исследование приложения</strong>: разобраться в разрешениях и компонентах, проверить источник подписи, изучить структуру кода и замысел &mdash; читать приложение так же, как открытый проект</li>
                <li><strong>Оптимизация опыта</strong>: убрать лишний код и неиспользуемые ресурсы, сократить языки по необходимости &mdash; приложение становится легче, быстрее и экономнее</li>
                <li><strong>Локализация и тексты</strong>: добавлять, изменять и удалять языки в resources.arsc, массово дополнять переводы &mdash; говорить на языке своих пользователей</li>
                <li><strong>Интерфейс и новые функции</strong>: добавлять, удалять и менять элементы разметки, упаковывать локальные изображения в drawable за один шаг &mdash; результат виден сразу</li>
                <li><strong>Порядок в Dex и рефакторинг</strong>: добавлять классы, массово удалять неиспользуемые, переименовывать пакеты и классы в аккуратный вид &mdash; ссылки и манифест синхронизируются</li>
                <li><strong>Кастомизация и исправления</strong>: менять идентичность приложения для тестов, точечно править Smali, байты и SO, устранять накопившиеся проблемы</li>
            </ul>
            <p class="intro-lead" style="margin-top:14px;">
                <strong>Чего мы ожидаем:</strong> пусть эти возможности служат тому, чтобы <strong>понимать, как всё устроено</strong>, <strong>улучшать опыт</strong> и <strong>делать приложения лучше</strong> &mdash;
                учёбе, качеству и пользе; уважайте труд разработчиков и соблюдайте закон и условия лицензий.
            </p>
            <p class="intro-lead" style="margin-top:18px;margin-bottom:12px;">Не знаете, с чего начать? Просто скажите так (замените <span class="path">/xxx/&hellip;</span> на свой путь):</p>

            <div class="example-box">
                <span class="example-label">Пример 1 &middot; Массовая работа с таблицей ресурсов + полная сборка</span>
                <div class="example-text">&laquo;Сократи многоязычные строковые ресурсы в <span class="path">/xxx/xxx/xxx.apk</span>, добавь переводы на китайский и английский, сделай языком по умолчанию японский, затем собери, подпиши, проверь и установи на телефон, чтобы всё запустилось.&raquo;</div>
            </div>

            <div class="example-box">
                <span class="example-label">Пример 2 &middot; Доработка интерфейса + новые ресурсы + упаковка изображения</span>
                <div class="example-text">&laquo;Доработай <span class="path">/xxx/xxx/xxx.apk</span>: под кнопкой &laquo;Копировать код регистрации&raquo; добавь кнопку &laquo;Тест&raquo;; её текст и всплывающий Toast (hello, np mcp) должны ссылаться на ресурсы resources.arsc, а фоновое изображение <span class="path">/xxx/xxx.png</span> упакуй в drawable; когда закончишь, собери, подпиши и установи на телефон автоматически.&raquo;</div>
            </div>

            <div class="example-box">
                <span class="example-label">Пример 3 &middot; Порядок в Dex (в сторону уменьшения)</span>
                <div class="example-text">&laquo;Изучи структуру и связи старого унаследованного SDK в <span class="path">/xxx/xxx/xxx.apk</span>: массово удали классы, которые больше не используются, аккуратно перепиши ссылки, переименуй пакет в общепринятый вид, затем собери, подпиши и установи на телефон, чтобы убедиться, что всё работает.&raquo;</div>
            </div>

            <p class="intro-lead" style="margin-top:18px;">
                А дальше? Добавьте адрес этой страницы в свой MCP-клиент (например, Claude) и просто произнесите первую фразу &mdash;
                ИИ сам выберет инструменты, пройдёт весь путь и установит приложение на телефон; вам останется принять результат.
            </p>
        </div>

        <!-- ========== Part 1: tutorial ========== -->
        <div class="card">
            <h2>Как пользоваться</h2>
            <p style="margin-bottom:16px;">На примере <a href="https://rikka-ai.com/download" target="_blank">RikkaHub</a> показано, как настроить и использовать службу MCP в NP Manager.<br>
            RikkaHub &mdash; простой и мощный ИИ-чат для Android; поддерживает OpenAI, Google, Anthropic, DeepSeek и другие популярные API.</p>

                <div class="step">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <p><strong>Скачайте и установите RikkaHub</strong></p>
                        <p>Откройте <a href="https://rikka-ai.com/download" target="_blank">rikka-ai.com/download</a>, скачайте APK и установите на устройство; можно воспользоваться прямой ссылкой ниже (arm64-v8a, без посещения сайта).</p>
                        <p><a href="https://normalplayer.top:9443/member/view/fileDownload/RikkaHub_3.1.1.apk" download style="display:inline-block;padding:8px 18px;border:1px solid #4a90d9;border-radius:6px;color:#4a90d9;text-decoration:none;font-weight:bold;">&darr; Скачать RikkaHub 3.1.1 (arm64-v8a)</a></p>
                    </div>
                </div>

            <div class="step">
                <div class="step-num">2</div>
                <div class="step-content">
                    <p><strong>Добавьте провайдера ИИ</strong></p>
                    <p>Откройте RikkaHub, нажмите <span class="code">Настройки</span> в левом нижнем углу, перейдите на страницу <span class="code">Провайдеры</span>, добавьте свой сервис ИИ (например, DeepSeek или OpenAI) и укажите нужную модель.</p>
                </div>
            </div>

            <div class="step">
                <div class="step-num">3</div>
                <div class="step-content">
                    <p><strong>Настройте MCP-сервер</strong></p>
                    <p>В настройках RikkaHub найдите <span class="code">MCP-серверы</span> и добавьте новый MCP:</p>
                    <ul>
                        <li>Имя: <span class="code">NPMCP</span> (можно любое)</li>
                        <li>Включено: включите переключатель</li>
                        <li>Тип транспорта: выберите <span class="code">Streamable HTTP</span></li>
                    </ul>
                    <div class="img-wrap">
                       <img src="./images/s3.jpg" alt="Скриншот настройки MCP-сервера"/>
                    </div>
                </div>
            </div>

            <div class="step">
                <div class="step-num">4</div>
                <div class="step-content">
                    <p><strong>Запустите службу MCP в NP Manager</strong></p>
                    <p>Откройте NP Manager, в левом меню перейдите в <span class="code">Инструменты &rarr; APK MCP</span> и нажмите <span class="code">Запустить службу</span>.</p>
                    <div class="highlight">После запуска нажмите на адрес в локальной сети, чтобы скопировать адрес службы; формат: <code>http://192.168.x.x:8787/mcp</code></div>
                </div>
            </div>

            <div class="step">
                <div class="step-num">5</div>
                <div class="step-content">
                    <p><strong>Укажите адрес службы</strong></p>
                    <p>Вставьте скопированный на предыдущем шаге адрес в поле <span class="code">Адрес службы</span> в настройках MCP в RikkaHub и сохраните.</p>
                    <div class="img-wrap">
                       <img src="./images/s5.jpg" alt="Скриншот ввода адреса службы"/>
                    </div>
                </div>
            </div>

            <div class="step">
                <div class="step-num">6</div>
                <div class="step-content">
                    <p><strong>Создайте новый диалог</strong></p>
                    <p>Вернитесь на главный экран RikkaHub, нажмите <span class="code">Новый диалог</span> и выберите внизу настроенную модель.</p>
                </div>
            </div>

            <div class="step">
                <div class="step-num">7</div>
                <div class="step-content">
                    <p><strong>Включите инструменты MCP и начинайте</strong></p>
                    <p>В диалоге нажмите <span class="code">+</span> рядом с полем ввода, выберите <span class="code">MCP-серверы</span> и включите <span class="code">NPMCP</span>.</p>
                    <div class="highlight">Теперь ИИ-помощник в чате может вызывать инструменты MCP NP Manager! Например:<br>
                    <em>&laquo;Покажи все приложения, установленные на телефоне&raquo;</em><br>
                    <em>&laquo;Покажи файлы в каталоге /sdcard/Download/&raquo;</em><br>
                    <em>&laquo;Проанализируй разрешения и компоненты этого APK&raquo;</em></div>
                    <div class="step-images">
                       <img src="./images/s7-1.jpg" alt="Включение MCP, шаг 1"/>
                       <img src="./images/s7-2.jpg" alt="Включение MCP, шаг 2"/>
                       <img src="./images/s7-3.jpg" alt="Включение MCP, шаг 3"/>
                    </div>
                </div>
            </div>

            <h3>Аутентификация по токену доступа (необязательно)</h3>
            <p>Откройте <span class="code">Инструменты &rarr; APK MCP</span>, нажмите <span class="code">Настройки</span> и выберите <span class="code">Аутентификация по токену доступа</span>. Создайте один или несколько именованных токенов и включите аутентификацию. После этого каждый запрос клиента должен содержать токен:</p>
            <ul>
                <li>Клиенты с полем Bearer Token: вставьте сам токен (он начинается с <span class="code">npmcp_</span>).</li>
                <li>Клиенты с настраиваемым заголовком: <span class="code">Authorization: Bearer &lt;токен&gt;</span>.</li>
                <li>Проверка <span class="code">/mcp/health</span> при включённой аутентификации также требует этот заголовок.</li>
            </ul>
            <div class="highlight">Токены только идентифицируют клиентов и не шифруют трафик &mdash; используйте их только в доверенной локальной сети. После создания токен можно выбрать в списке, чтобы открыть сведения, скопировать или переименовать. После отзыва токена клиенты с ним теряют доступ.</div>

            <div class="divider">&middot; &middot; &middot;</div>

            <h3>Подсказки</h3>
            <ul>
                <li>Убедитесь, что телефон и ИИ-клиент в одной локальной сети, либо пробросьте порт на телефоне</li>
                <li>Служба MCP поддерживает несколько клиентов одновременно, у каждого свой сеанс</li>
                <li>Если адрес службы изменился, достаточно обновить его в RikkaHub</li>
                <li>Порт и максимальное число хранимых сеансов задаются в диалоге MCP</li>
                <li>Служба держится в работе через уведомление переднего плана и CPU WakeLock и не запрашивает управление Wi-Fi; при нестабильном подключении отключите спящий режим Wi-Fi вручную и добавьте NP Manager в белый список оптимизации батареи</li>
                <li>Длительные задачи &mdash; сжатие, подпись, сравнение APK &mdash; по-прежнему ограничены таймаутом инструментов MCP-клиента; журнал службы фиксирует requestId, имя инструмента и время выполнения, чтобы понять причину обрыва</li>
                <li>Сообщения вида &laquo;в подключении отказано / Failed to connect&raquo; обычно означают мгновенный обрыв процесса службы или потерю сети при засыпании телефона: сеансы и несохранённые правки хранятся на диске, поэтому после восстановления службы откройте тот же APK и продолжайте &mdash; работа не потеряется; краткий отказ подключения при горячем обновлении или ручном перезапуске службы ожидаем &mdash; просто повторите попытку после переподключения</li>
            </ul>
        </div>

        <!-- ========== Part 2: tool reference ========== -->
        <div class="card">
            <h2>Доступные инструменты</h2>
            <p style="margin-bottom:16px;">По умолчанию включены все группы, кроме «Удалённые серверы (SSH/SFTP)»: она остаётся выключенной, пока вы не включите её в настройках MCP &gt; «Группы инструментов». Остальные группы можно ограничить кнопкой «Только базовые» и включать по мере необходимости. Если в списке нет инструментов Python, FFmpeg, TermEx, плагинов терминала или Linux, включите «Shell и Python» и обновите список инструментов в клиенте. Изменения действуют сразу. При вызове отключённого инструмента возвращается ошибка TOOL_DISABLED.</p>

            <div class="tool-grid">
                <nav class="group-nav" id="group-nav"><a href="#grp-1" data-target="grp-1">Открыть приложение</a><a href="#grp-2" data-target="grp-2">Просмотр</a><a href="#grp-3" data-target="grp-3">Правка</a><a href="#grp-4" data-target="grp-4">Dex</a><a href="#grp-5" data-target="grp-5">Библиотеки SO</a><a href="#grp-6" data-target="grp-6">Сборка и установка</a><a href="#grp-7" data-target="grp-7">Сеансы</a><a href="#grp-8" data-target="grp-8">Файлы</a><a href="#grp-9" data-target="grp-9">Вспомогательные</a><a href="#grp-10" data-target="grp-10">Удалённые серверы</a></nav>
                <div class="tool-group" id="grp-1">
                <div class="tool-group-title">Шаг 1 &middot; Открыть приложение<small>Любая работа с APK начинается здесь</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_open</div>
                    <div class="tool-desc">Открывает APK и создаёт рабочую область: сначала готовится список классов, затем в фоне прогревается поиск; причину очереди видно, а при переключении APK старая рабочая область и несохранённые правки сохраняются. Состояние кеша декодирования XML честно делится на три уровня &mdash; не сканировался, частично, полностью &mdash; и даже после полного сканирования перечисляются записи, которые не удалось декодировать; текстовый XML участвует в поиске как текст, а непокрытые участки никогда не выдаются за 100% покрытия.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_list_available_apks</div>
                    <div class="tool-desc">Находит доступные APK и группирует сборки с одинаковым именем; кандидатов на очистку можно посмотреть заранее, но перед удалением каждый пункт всё равно нужно проверить.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_pull_apk</div>
                    <div class="tool-desc">Извлекает установленное приложение с телефона в APK-файл &mdash; первый шаг при изучении установленного приложения; ответ содержит общее и пофайловое время, чтобы большие пакеты не стали сюрпризом.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_edit_open</div>
                    <div class="tool-desc">Открывает сеанс правки: все дальнейшие изменения идут внутри сеанса и не затрагивают исходный APK. Если остались старые сеансы, подсказывает, как их очистить.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_close</div>
                    <div class="tool-desc">Удаляет ставшую ненужной временную рабочую область; сначала останавливается прогрев ресурсов и ссылок на код, а если работа ещё идёт, каталог сохраняется и предлагается повторить позже. Старые рабочие области не затрагиваются.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_release_cache</div>
                    <div class="tool-desc">Освобождает кеш рабочей области при нехватке памяти, не закрывая её; мягкое освобождение сохраняет результаты декодирования ресурсов, чтобы последующее чтение не платило за разбор повторно.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-10-07</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-2">
                <div class="tool-group-title">Сначала разобраться &middot; Просмотр и анализ<small>Информация, разрешения, код и ресурсы &mdash; полная проверка</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_get_apk_info</div>
                    <div class="tool-desc">Основная карточка APK: имя пакета, версия, размер, разрешения и компоненты. С неё начинают знакомство с APK. Для .apks/.xapk/.apkm читается основной APK внутри архива.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_manifest</div>
                    <div class="tool-desc">&laquo;Инструкция&raquo; приложения: разрешения, стартовый экран и объявления всех компонентов.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_list</div>
                    <div class="tool-desc">Показывает классы, файлы и ресурсы внутри APK; при устаревшей рабочей области или сеансе подсказывает открыть заново, сокращённый вывод всё равно содержит полные ошибки, а чтение базовой версии предупреждает, что правки сеанса не учтены. Если имена ресурсов обфусцированы, ищите по id с префиксом 0x (например, 0x7f08), а при нулевом результате будет предложен альтернативный способ. Для файлов пакета можно передать fields и получить только name/size &mdash; постраничный ответ уменьшится более чем вдвое. Новое представление &laquo;текстовые записи&raquo;: отбирает записи, которые действительно читаются как текст, и сообщает определённую кодировку (сначала UTF-8, затем GBK/GB18030); двоичный XML, таблица ресурсов и dex из res/ в выборку не попадают, поэтому редактируемые файлы можно выбрать без пробных чтений.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_search</div>
                    <div class="tool-desc">Ищет код, ресурсы и символы SO в APK; у больших пакетов первый прогрев разнесён по времени с индексацией, а при нехватке памяти сообщаются этап сбоя и совет повторить. Регулярные выражения smali поддерживают якоря ^/$ в начале и конце строки. У холодного поиска по XML-разметке есть бюджет: при превышении возвращаются partial и покрытие, нулевой результат прямо говорит &laquo;покрытие неполное&raquo;, а повторный запуск с теми же аргументами продолжает скан до сходимости; передайте &laquo;без бюджета&raquo;, чтобы получить всё за один вызов, &mdash; у больших холодных пакетов вызов автоматически уходит в фоновую задачу (номер задачи, диапазон оценки времени и живой прогресс декодирования), не доводя клиент до таймаута. Для просмотра одного файла разметки прогрев не нужен: декодируется только эта запись, ответ за миллисекунды.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_prewarm_status</div>
                    <div class="tool-desc">Отдельно показывает очередь, прогресс и число сбоев прогрева строк и символов SO &mdash; помогает разобраться, почему первый поиск медленный; проверка прогресса не запускает задачу.</div>
                    <span class="tool-tag">Чтение</span>
                    <span class="tool-birth">2026-10-16</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_outline_class</div>
                    <div class="tool-desc">Показывает методы и поля класса; обязателен locator dex_class, а ошибочно переданный className получает явную подсказку о правильной форме.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_read_text</div>
                    <div class="tool-desc">Читает код, разметку и текст внутри APK &mdash; читайте перед правкой; по умолчанию компактный режим (пояснения сворачиваются в короткие метки, compact=false возвращает полные объяснения), а чтение базовой версии предупреждает, что правки сеанса не учтены. Передайте encoding, чтобы корректно показать GBK и другие не-UTF-8 файлы (определение кодировки начинается с UTF-8 и только при неудаче сообщает GBK/GB18030; если определить не удалось, текст показывается как UTF-8 с пометкой о возможных искажениях); такие файлы нельзя править как текст &mdash; нужна побайтовая запись. В ответе два номера версии &mdash; текстовый и байтовый, чтобы не перепутать инструменты.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_read_resource</div>
                    <div class="tool-desc">Читает текущее значение ресурса и цепочку ссылок; поддерживает одиночное и пакетное чтение, по умолчанию компактно, при наличии сеанса правки отмечается риск базовой версии, а неверные аргументы указывают конкретное место. Для двоичных ресурсов вроде иконок возвращается путь к файлу внутри пакета (флаг rawValueFallback) &mdash; можно сразу извлекать; variant=* отдаёт значения всех языковых и плотностных вариантов сразу.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_read_resource_tree</div>
                    <div class="tool-desc">Просмотр типов ресурсов и языковых конфигураций с фильтром по типу и сохранением свёрнутости; после раскрытия можно скопировать точный путь конфигурации, а повторяющиеся предупреждения о базовой версии сворачиваются. В раскрытом виде тип по умолчанию показывает не более 20 узлов конфигураций (многоязычные и многоплотностные пакеты больше не раздувают ответ), остаток виден на узле типа; передайте configLimit или 0 для полного списка. entryOffset в оконном чтении &mdash; число пропусков среди найденных записей, выход за границы даёт явную ошибку и альтернативный путь по id.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_read_bytes</div>
                    <div class="tool-desc">Читает исходные байты файла внутри APK &mdash; для сверки двоичного содержимого.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_signature</div>
                    <div class="tool-desc">Показывает, кто подписал приложение, какой сертификат использован и не пересобиралось ли оно. Для .apks/.xapk/.apkm берётся основной APK внутри архива.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_entry_type</div>
                    <div class="tool-desc">Определяет реальный формат файла внутри APK (zip/png/dex/arsc/json/prof и т. д.) по заголовку, а не по расширению.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_diff</div>
                    <div class="tool-desc">Сравнивает два APK: классы, методы и файлы перечисляются построчно &mdash; удобно сравнивать до и после правок. Результат сгруппирован как добавлено/удалено/изменено, поэтому при просмотре изменений переключайте категорию по подсказке. Для больших пакетов передайте dexEntries, чтобы сравнить только изменённые dex (список даёт сама сборка), или включите фоновый режим, если полное сравнение слишком медленное. diffType=so сравнивает нативные библиотеки только на чтение: стороны могут быть отдельными ELF-файлами или точными записями архива (entryA/entryB чувствительны к регистру, первый SO не выбирается автоматически), выдаются три независимых вывода &mdash; байты файла, структура, функции &mdash; и покрытие по домену; функции сравниваются только в диапазонах, подтверждённых символом и полностью отображённых на исполняемые байты, а нулевой размер, дубли имён и неизвестные диапазоны всегда помечаются &laquo;требует проверки&raquo;, без мнимого совпадения. Сравнение архива с отдельным файлом тоже поддерживается.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_so_diff_read</div>
                    <div class="tool-desc">Читает comparisonId, полученный из np_apk_diff с diffType=so: постранично по домену, категории или поисковому слову, по itemId &mdash; метаданные, hex-байты или ассемблер функций (ограниченное окно), по окончании вызовите close. Результаты привязаны к текущему сеансу MCP и истекают после 15 минут без обращений или через 2 часа; постраничный просмотр идёт по одному снимку и не повторяет анализ. При разных архитектурах структура, зависимости, символы и байты остаются доступными, а домен функций прямо помечается &laquo;несравнимо&raquo;.</div>
                    <span class="tool-tag">Чтение</span>
                    <span class="tool-birth">2026-10-30</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_xref_resource</div>
                    <div class="tool-desc">Показывает, где ресурс определён и где используется; для файловых ресурсов перечисляются реальные пути файлов для каждого языка или конфигурации экрана.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-3">
                <div class="tool-group-title">Пора менять &middot; Правка контента<small>Код и тексты, замена картинок, добавление и удаление файлов</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_edit_text</div>
                    <div class="tool-desc">Правит код и текст разметки в сеансе APK с поиском по тексту, строке и элементу; сначала читайте, потом правьте &mdash; при неверных аргументах весь пакет отклоняется, чтобы случайно не потерять содержимое.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_read_java</div>
                    <div class="tool-desc">Преобразует Smali класса в читаемый Java; если преобразование невозможно, автоматически возвращается к псевдокоду Smali (отладочный шум .line по умолчанию свёрнут, includeLineInfo=true даёт исходный вид).</div>
                    <span class="tool-tag">Чтение</span>
                    <span class="tool-birth">2026-10-05</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_edit_resource</div>
                    <div class="tool-desc">Правит таблицу ресурсов: строки, стили и языковые конфигурации добавляются, изменяются и удаляются здесь; за один вызов можно обработать много записей, при сбое весь пакет откатывается и не остаётся наполовину применённых изменений, а перед пакетной операцией доступен предпросмотр списка добавлений, изменений и удалений. Клонирование языковой конфигурации принимает реальные коды языков и объясняет неподдерживаемые; нужные записи можно сразу исключить, а при перезаписи клонированной конфигурации достаточно одной записи; массовое удаление требует подтверждения, а записи, которых не хватает при полной замене конфигурации, выделяются на верхнем уровне.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_common_edit</div>
                    <div class="tool-desc">Меняет имя приложения, версию и иконку одной фразой; после записи всё читается обратно и проверяется &mdash; ложного успеха не бывает. Подпись следует настройке автоподписи: при выключенной настройке результат сохраняет старые данные V1 без переподписи, а имя по умолчанию получает суффикс _unsigned.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_edit_package_name</div>
                    <div class="tool-desc">Меняет имя пакета приложения (его идентичность) &mdash; нужно, когда для теста ставят несколько версий рядом. Все остатки старого имени пакета в манифесте (файл, строка, атрибут) перечисляются сразу, так что глобальный поиск вручную не нужен. Чтобы получить случайное имя, не связанное с исходным, включите соответствующий параметр (сгенерированное имя так же корректно и работает на Android 5+). Подпись следует настройке автоподписи: при выключенной настройке результат сохраняет старые данные V1 без переподписи, а имя по умолчанию получает суффикс _unsigned.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_patch_bytes</div>
                    <div class="tool-desc">Вставляет, удаляет или заменяет байты файла внутри APK, с предварительным просмотром; после записи содержимое проверяется, при сбое восстанавливается, а неудача отката сообщается явно. Нужна байтовая версия (byteTargetVersion из read_bytes или read_text); текстовая версия даёт явную ошибку и правильное значение.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_write_entry_bytes</div>
                    <div class="tool-desc">Записывает содержимое целого файла в APK за один вызов: достаточно hex или base64 &mdash; текст в GBK и других не-UTF-8 кодировках и небольшие двоичные файлы больше не требуют временного файла; запись проверяется транзакционно и откатывается при сбое.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-10-23</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_add_files</div>
                    <div class="tool-desc">Добавляет новые файлы в APK; при замене существующего файла возвращаются старый размер, старая версия и старый CRC32 перезаписанного содержимого &mdash; для последующего аудита.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_add_drawable</div>
                    <div class="tool-desc">Превращает одну картинку в ресурс-изображение приложения за один шаг &mdash; для добавления иконок и замены фона.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-28</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_delete_files</div>
                    <div class="tool-desc">Удаляет файлы из APK; если файл используется изображением-ресурсом, зарегистрированным в этом сеансе, регистрация ресурса удаляется вместе с ним.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_extract_files</div>
                    <div class="tool-desc">Выгружает файлы из APK в хранилище телефона.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-4">
                <div class="tool-group-title">Работа на уровне Dex<small>Добавление, удаление, просмотр и переименование классов</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_stats</div>
                    <div class="tool-desc">Показывает масштаб кода: сколько классов и методов и как они распределены; несколько classes.dex идут в естественном числовом порядке, а повторные запросы используют кеш версии содержимого.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_xref</div>
                    <div class="tool-desc">Отвечает на вопрос &laquo;кто использует этот класс или метод&raquo; до удаления или правки кода; поддерживаются и Unicode-обфусцированные имена вроде символов PUA.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_patch_instructions</div>
                    <div class="tool-desc">Правит код по позиции инструкции, в том числе в нескольких местах за один вызов; при выполнении условий сборка быстрая, иначе объясняется причина и выполняется полная сборка.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <span class="tool-birth">2026-10-05</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_delete_classes</div>
                    <div class="tool-desc">Массово удаляет ненужные классы, в том числе целыми пакетами. Влияние показывается заранее и охватывает скрытые висячие ссылки вроде оставшихся от прежнего переименования, а проверка сборки страхует ещё раз.</div>
                    <span class="tool-tag">Запись</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_add_class</div>
                    <div class="tool-desc">Добавляет новый класс в приложение; результат содержит classTargetVersion каждого нового класса для дальнейших правок. Без явного места выбирается самый дешёвый вариант, поэтому в большом пакете добавление одного класса не перекодирует весь dex; первое добавление в большом пакете автоматически продолжается в фоне с уведомлением &mdash; ждать не нужно.</div>
                    <span class="tool-tag">Запись</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_create</div>
                    <div class="tool-desc">Создаёт новый файл кода dex.</div>
                    <span class="tool-tag">Запись</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_rename_class</div>
                    <div class="tool-desc">Переименовывает класс и автоматически обновляет все места, где он используется.</div>
                    <span class="tool-tag">Запись</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_rename_package</div>
                    <div class="tool-desc">Переименовывает целый пакет с полной синхронизацией всех ссылок. Предпросмотр и фактическое переименование в больших пакетах переходят в фоновую задачу и могут быть отменены в любой момент; первая оценка времени завышена, затем калибруется по фактическим замерам.</div>
                    <span class="tool-tag">Запись</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-5">
                <div class="tool-group-title">Native (библиотеки SO)<small>Анализ и изменение нативного кода</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_inspect</div>
                    <div class="tool-desc">Показывает архитектуру SO, символы и доступные данные Flutter и Dart.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_read_items</div>
                    <div class="tool-desc">Списки ELF, классы, методы, поля, пул, ссылки и вызовы Dart.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_map_address</div>
                    <div class="tool-desc">Сопоставляет смещения и адреса с функциями ELF и Dart.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_disassemble</div>
                    <div class="tool-desc">Показывает ассемблер по адресу или имени с псевдонимами и строками Dart.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_xref</div>
                    <div class="tool-desc">Ищет прямые ссылки по адресу, имени метода Dart или псевдониму.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_function_cfg</div>
                    <div class="tool-desc">Показывает блоки и переходы функции по имени или псевдониму Dart.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_pseudocode</div>
                    <div class="tool-desc">Показывает псевдокод функции SO с именами и строками Dart.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-10-06</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_patch_instructions</div>
                    <div class="tool-desc">Правит ассемблерные инструкции SO для ARM, Thumb, ARM64, x86 и x64 с выбором расширений CPU; проверки общие с интерфейсом, поэтому сначала откройте сеанс правки.</div>
                    <span class="tool-tag">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_patch_string</div>
                    <div class="tool-desc">Меняет строки SO в сеансе. Для Dart сохраните длину и проверьте общие ссылки.</div>
                    <span class="tool-tag">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-6">
                <div class="tool-group-title">Сборка и установка<small>Проверка, упаковка, подпись, установка, запуск</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_edit_check</div>
                    <div class="tool-desc">Проверяет ресурсы, код и остаточные ссылки перед упаковкой, сообщает результат и предсказывает путь код-патча при параметрах по умолчанию; фактический результат виден после сборки.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_session_diff</div>
                    <div class="tool-desc">Сверка перед сборкой: за один вызов видно, какие классы и методы сеанс изменил относительно исходного пакета и где именно, включая двоичные патчи внутри SO &mdash; сначала собирать не нужно. Отсутствие реальных изменений тоже сообщается прямо.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-10-09</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_verify_dex</div>
                    <div class="tool-desc">Проверяет статические риски кода APK и может сочетаться с системной проверкой, обрабатывая классы по одному для снижения пика памяти; незавершённая проверка помечается явно и не считается пропуском всего пакета.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-28</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_verify_status</div>
                    <div class="tool-desc">Проверьте очередь, подтверждение на телефоне и вывод SSH или отмените задание.</div>
                    <span class="tool-tag">Чтение</span>
                    <details><summary>Инструкции и ошибки</summary>Для получения результата укажите исходный jobId и includeResult=true. При обрыве связи проверьте состояние перед повтором. В том же сеансе можно передать cancel=true для задач с поддержкой отмены. Уже записанные изменения сохранятся.</details>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_build</div>
                    <div class="tool-desc">Упаковывает правки сеанса и по настройке приложения «Автоподпись» либо подписывает результат, либо (если настройка выключена) публикует неподписанный APK с сохранёнными исходными данными старой V1-подписи (установить нельзя, имя по умолчанию с _unsigned; для подписи вызовите np_sign_apk). Показывает фактический путь патча или причину перекодирования; автоочистку можно пропустить на один запуск, а очистка защищает только что созданный APK. Передайте outputPath, чтобы сразу положить результат в нужный каталог и сэкономить копирование; сборка включает все проверки, поэтому успешный артефакт &mdash; авторитетный результат и повторная проверка правки не нужна. В историю сбоев попадают только реальные ошибки записи, а неверные аргументы или срабатывания защиты кодировки и версии не учитываются.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_build_plan</div>
                    <div class="tool-desc">Показывает изменения, результаты проверок и рекомендации перед сборкой; willSign отражает настройку автоподписи (false предупреждает, что сборка будет без подписи); кандидатов на автоочистку можно посмотреть, ничего не удаляя и не меняя настройки.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_sign_apk</div>
                    <div class="tool-desc">Подписывает APK &mdash; без подписи установка невозможна. Явный инструмент подписи: всегда подписывает независимо от настройки автоподписи, поэтому используйте его после сборки без подписи или когда нужна другая подпись. .apks/.xapk/.apkm переподписывает каждый внутренний APK и упаковывает заново.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_install</div>
                    <div class="tool-desc">Устанавливает или переустанавливает APK; системное окно подтверждения требует участия человека, а результат сохраняет состояние до и после установки и связанную задачу; если что-то подтвердить нельзя, это прямо указано. Неподписанные результаты и результаты со старой V1-подписью определяются по содержимому (включая копии, переименованные файлы и вывод других инструментов редактирования) и отклоняются с понятной ошибкой и советом сначала подписать через np_sign_apk. Архив .apks/.xapk/.apkm можно установить напрямую. При сбое или тайм-ауте установки прилагается исходная системная причина (например INSTALL_FAILED_INSUFFICIENT_STORAGE), статус PackageInstaller и диагностика свободного места; если свободного места меньше размера APK, установка сразу завершается ошибкой, а не только сообщает о тайм-ауте.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_launch</div>
                    <div class="tool-desc">Запускает установленное приложение и проверяет, что оно вышло на передний план; если вывод запуска явно указывает на системное ограничение, прилагаются основание и советы по диагностике.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_display_open</div>
                    <div class="tool-desc">Открывает приложение на фоновом экране, основной остаётся вашим. Нужны Root или Shizuku и Android 11+. Если Shizuku от root, NP запускает отдельный процесс и не меняет его uid.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-11-18</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_display_close</div>
                    <div class="tool-desc">Закрывает виртуальный экран и возвращает перенесённые приложения на основной. Если вернуть не удалось, экран остаётся открытым, чтобы задача не пропала.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-11-18</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_display_action</div>
                    <div class="tool-desc">Нажимает, листает, шлёт клавиши или вводит текст на открытом виртуальном экране. Ошибка не попадает на основной экран.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-11-18</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_screenshot</div>
                    <div class="tool-desc">Снимает текущий экран в изображение; можно дождаться, пока нужное приложение выйдет на передний план, а при неверном приложении выдаётся явное предупреждение. Если в момент снимка на переднем плане не целевое приложение, файл по умолчанию сохраняется как &laquo;путь + .mismatch&raquo;, чтобы снимок чужого приложения не выдал себя за доказательство (savedTo/capturedPackage показывают реальный файл и фактически снятый пакет; captureOnMismatch=true возвращает прежнее поведение).</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-30</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_status</div>
                    <div class="tool-desc">Проверьте доступность Root, Shizuku и состояние последнего подключения к WebView.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-10-03</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_ui_dump</div>
                    <div class="tool-desc">Снимает дерево элементов текущей страницы, чтобы ИИ понимал, что на экране; с именем пакета возвращаются только элементы этого приложения, без чужих интерфейсов; без Root или Shizuku недоступно.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-30</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_ui_assert</div>
                    <div class="tool-desc">Проверяет наличие или отсутствие элемента и сразу выдаёт результат; если целевое приложение не на переднем плане, результат считается &laquo;не определён&raquo;, поэтому текст другого приложения не может дать ложный пропуск; долгий холодный старт сообщается, а не зависает, появление Toast определяется автоматически (только окно, без текста), а сам текст всё равно нужно проверять глазами.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_ui_click</div>
                    <div class="tool-desc">Нажимает элемент интерфейса, при желании со скриншотом-доказательством; если приложение ушло в фон, оно возвращается и нажатие повторяется; с именем пакета элемент ищется только в целевом приложении, чтобы не нажать одноимённую кнопку в другом. Чтобы автоматически подтвердить появление Toast, добавьте expectToast.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_ui_input</div>
                    <div class="tool-desc">Вводит текст в поле; приложение в фоне сначала возвращается. После ввода поле читается обратно, чтобы убедиться, что текст действительно записан; при неудаче выполняется одна повторная попытка и честное сообщение.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_logcat</div>
                    <div class="tool-desc">Читает журнал устройства с запросом по диапазону времени и буферу crash и сообщает окно покрытия; при sinceMs фильтр применяется до усечения, поэтому первая страница попадает около нужного момента, а незавершённая страница даёт курсор продолжения со сдвигом по времени. Если запрошенное окно старше буфера, прямо говорится &laquo;в окне журналов нет&raquo;, и граничные данные не выдаются за содержимое; при фильтре по пакету поиск PID идёт несколькими способами или заменяется совпадением по имени пакета вместо ошибки; межпакетное наблюдение ограничено, поэтому не судите о падениях по нему &mdash; для стабильности используйте инструмент отчётов о сбоях. Число строк ограничено с оценкой объёма, слишком большие стеки обрезаются целыми событиями, а заголовок исключения остаётся полным.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_crash_report</div>
                    <div class="tool-desc">Ищет по имени пакета сохранённые Java/native-падения, ANR и доступные сводки tombstone в рамках бюджета; по таймауту возвращает частичный результат, а не зависает. Если процесс завершается сразу после нажатия, сначала найдите причину им, затем повторите проверку интерфейса.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-10-02</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_smoke_test</div>
                    <div class="tool-desc">Дымовой тест одним вызовом: запускает приложение, по порядку нажимает и вводит, проверяет, делает снимки и читает журнал; проверки оцениваются по последнему интерфейсу после шага, после ввода клавиатура убирается, при потере переднего плана приложение возвращается и работа продолжается; серверный бюджет времени не даёт даже длинным сценариям привести клиент к таймауту.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_runtime_report</div>
                    <div class="tool-desc">С согласия пользователя собирает сведения об установленных приложениях, текущий экран, снимки и журнальные доказательства; обнаружение падений объединяет журнал и записи DropBox на диске &mdash; два источника (падение сразу после установки, не попавшее в журнал, тоже обнаруживается, а учитываются только последние 30 минут, чтобы избежать исторических ложных срабатываний); этап, пропущенный из-за бюджета, не считается сбоем, и только реальные сбои помечают partial с указанием места; это вспомогательная диагностика, а не официальная приёмка.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_hash_files</div>
                    <div class="tool-desc">Сравнивает отпечатки файлов до и после сборки, подтверждая, что правка действительно попала в пакет.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-7">
                <div class="tool-group-title">Управление сеансами<small>Просмотр и очистка сеансов правки</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_session_list</div>
                    <div class="tool-desc">Перечисляет все сеансы правки, и сразу видно, что каждый изменил; при конфликте записи здесь видно, кто держит блокировку.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-28</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_session_delete</div>
                    <div class="tool-desc">Удаляет ненужные сеансы правки &mdash; уборка.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-28</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_session_gc</div>
                    <div class="tool-desc">Сначала предпросмотр, затем пакетная очистка устаревших сеансов; несохранённые изменения по умолчанию защищены, случайного удаления не будет.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-8">
                <div class="tool-group-title">Файлы и система<small>Операции с файлами телефона, полезны и без APK</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_list_directory</div>
                    <div class="tool-desc">Показывает содержимое папки телефона &mdash; для поиска файлов; недоступные места честно описываются, а не выглядят пустой папкой, а частично видимые каталоги вроде /data помечаются как неполные.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_get_file_info</div>
                    <div class="tool-desc">Показывает размер файла и время изменения и подтверждает существование; при привилегированном канале выдаётся явный вывод о читаемости и записи (с пометкой, если определить нельзя).</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_search_text_in_files</div>
                    <div class="tool-desc">Ищет текст в нескольких файлах и автоматически пропускает двоичные; большие каталоги обрабатываются постранично, а незавершённая страница возвращает токен продолжения для следующего скана.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_search_text</div>
                    <div class="tool-desc">Ищет текст в одном файле с регулярными выражениями и постранично, номера найденных строк считаются с 1; для продолжения используется подсказанный инструмент.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_read_text</div>
                    <div class="tool-desc">Читает текст построчно. Для продолжения используйте действие из ответа.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_edit_text</div>
                    <div class="tool-desc">Заменяет, вставляет или удаляет содержимое текстового файла под защитой блокировки версии; неверные аргументы или отсутствие тела записи отклоняют весь пакет, а для удаления текста нужно явно пустое тело.</div>
                    <span class="tool-tag">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_read_bytes</div>
                    <div class="tool-desc">Показывает hex-байты файла окном; несколько безопасных системных информационных файлов тоже читаются, а специальные файлы вроде узлов устройств отклоняются.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_patch_bytes</div>
                    <div class="tool-desc">Правит содержимое файла по целочисленным байтовым позициям со вставкой, удалением и заменой; сначала сверяется версия файла, и при несовпадении любого патча пакет не применяется.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_search_bytes</div>
                    <div class="tool-desc">Ищет hex-байты в файле или записи архива (после распаковки), поддерживает несколько шаблонов, архивы с паролем и продолжение по записям; фильтр записей задаётся верхним entryPrefix по полному пути записи; поиск по всему диапазону не обрезается; если в самом архиве ничего не найдено, напоминает сначала распаковать; отказ в доступе даёт явный PERMISSION_DENIED с подсказкой по восстановлению, а не общую ошибку сканирования.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_hash_files</div>
                    <div class="tool-desc">Считает отпечатки файлов или записей архива для сверки; поддерживаются несколько безопасных системных информационных файлов, и каждый сбой объясняется.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_compress</div>
                    <div class="tool-desc">Упаковывает файлы в zip, 7z и другие форматы; zip и 7z принимают пароль для создания зашифрованного архива. При упаковке папки её имя сохраняется как префикс, а ответ содержит список реальных имён записей &mdash; гадать не нужно.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_extract</div>
                    <div class="tool-desc">Распаковывает архив и извлекает находящиеся в нём файлы.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_list_archive</div>
                    <div class="tool-desc">Показывает записи архива без распаковки: фильтр по префиксу пути, маске и файлам/каталогам, результат постранично; для зашифрованного архива сначала передайте пароль.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-10-23</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_edit_zip</div>
                    <div class="tool-desc">Правит zip напрямую: добавляет, удаляет и заменяет файлы без распаковки и повторной упаковки.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_exists</div>
                    <div class="tool-desc">Проверяет наличие файла. Если файла нет в личном хранилище NP, сообщает об отсутствии. Если не хватает прав, результат неизвестен.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_delete</div>
                    <div class="tool-desc">Удаляет файл или папку (подтверждение защищает от случайности, режим предпросмотра его не требует, системные каталоги всегда запрещены).</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_output_cleanup</div>
                    <div class="tool-desc">Очищает каталог вывода MCP от повторяющихся старых артефактов: в каждой группе остаются самые свежие, лишние удаляются; ваши собственные файлы и исходные APK используемых рабочих областей защищены навсегда. Сначала предпросмотр, затем подтверждение &mdash; случайного удаления не будет.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-10-06</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_move</div>
                    <div class="tool-desc">Перемещает или переименовывает файл (исходный файл исчезает &mdash; это перемещение, а не копирование; чтобы сохранить оригинал, используйте инструменты копирования).</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_storage_analyze</div>
                    <div class="tool-desc">Показывает объём каталога и время подсчёта корзин, если он включён.</div>
                    <span class="tool-tag">Только чтение</span>
                        <span class="tool-birth">2026-12-11</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_transfer_create</div>
                    <div class="tool-desc">Создаёт билет передачи. Для скачивания можно узнать размер и задать диапазон.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-12-11</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_transfer_status</div>
                    <div class="tool-desc">Показывает позицию докачки или размер последнего запроса на скачивание.</div>
                    <span class="tool-tag">Только чтение</span>
                        <span class="tool-birth">2026-12-11</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_dir_diff</div>
                    <div class="tool-desc">Сравнивает каталоги и предупреждает, если файлы сравнивались только по размеру.</div>
                    <span class="tool-tag">Только чтение</span>
                        <span class="tool-birth">2026-12-11</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_batch_task</div>
                    <div class="tool-desc">Проверьте пакетные операции с файлами и конфликты имён перед применением.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-12-11</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_session</div>
                    <div class="tool-desc">Токен сохраняет доступ к вкладке. Полный доступ отменяет запросы для всех клиентов.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Инструкции и ошибки</summary>Авторизация по токену зависит от общей настройки MCP. Укажите адрес для start или подключитесь через attach. start принимает emulation: devicePreset (desktop-1920x1080, iphone-15, ...), viewport{width,height}, deviceScaleFactor, mobile, uaPreset (mobile/desktop/tablet/custom), userAgent, language, timezone и colorScheme. Ответ возвращает фактические cssViewport, screen, dpr, ua и mobile, а start всегда возвращает environment. Окно и UA применяются напрямую; эмулируемое окно выкладывается 1:1 по CSS-размеру и больше не ограничено шириной панели (1920x1080 открывается напрямую, слишком большое окно масштабируется для показа), а requested содержит только явные поля этого вызова. Явные deviceScaleFactor, language, timezone и colorScheme требуют канала отладки WebView (CDP) и при невозможности вернуть EMULATION_UNSUPPORTED с фактическими значениями вместо тихого предупреждения. Масштаб пресета носит рекомендательный характер и отдаётся в environment.presetScaleAdvisory; для обязательного DPR передайте deviceScaleFactor. environment.screenEmulated показывает, следует ли screen за эмуляцией, mode — native, density, density+cdp или cdp. Если фоновый запуск заблокирован, нажмите уведомление. Подтвердите доступ на телефоне. По умолчанию разрешена только текущая вкладка в пределах одного источника. Остановка, смена вкладки, выход или пять минут простоя отменяют доступ, дальнейшие вызовы возвращают SESSION_EXPIRED. При BROWSER_FOREGROUND_REQUIRED вернитесь в NP и повторите попытку. BROWSER_DENIED означает отказ в доступе или смену источника. При BROWSER_BUSY подождите, при BROWSER_STALE_REF обновите снимок. После BROWSER_TIMEOUT или BROWSER_FAILED проверьте результат перед повтором. start и emulate используют одну политику замера: не дольше 6 секунд (эмуляция) или 3 секунды (нативно), без ожидания прогресса 100 и до стабилизации высоты документа; environment.sampledEarly отмечает ранний замер. cssViewport отдаётся по запрошенному размеру, если innerWidth и ширина документа в пределах ±1px, поэтому 1366 не читается как 1365. Ширина/высота вне 200..10000 или DPR вне 0.5..5 дают VIEWPORT_OUT_OF_RANGE, некорректный UA — UA_REJECTED, неподдерживаемое окно — EMULATION_UNSUPPORTED без изменения активных значений. Полный доступ в настройках MCP или окне разрешения по умолчанию выключен. При включении все клиенты MCP могут управлять сайтами без подтверждения, включая личные кабинеты. Тайм-аут подтверждения — BROWSER_APPROVAL_TIMEOUT. attach повторно проверяет разрешение и возвращает environment. Измеренное значение documentWidth может отличаться от cssViewport.width на 1px без предупреждения. closeAll закрывает вкладки, открытые этой сессией MCP и её userscript, возвращает closedTabs и не трогает вкладки пользователя; release только отзывает доступ. attach сохраняет эмуляцию. Для возврата к обычному режиму вызовите np_browser_emulate с reset=true. closeAll возвращает closedTabs и skippedUserTabs, число сохранённых вкладок вне набора скриптов, без адресов. При retrySameArguments=false не повторяйте вызов автоматически. При BROWSER_DENIED проверьте разрешение. При BROWSER_NOT_READY проверьте status и вызовите wait при наличии доступа или start при его отсутствии. После пяти минут бездействия SESSION_EXPIRED требует нового start. При VIEWPORT_OUT_OF_RANGE и UA_REJECTED исправьте параметры. При EMULATION_UNSUPPORTED проверьте active и cdpFailureReason и удалите неподдерживаемые поля.</details>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_tabs</div>
                    <div class="tool-desc">Посмотреть сайт, ход загрузки, размер видимой области и экрана.</div>
                    <span class="tool-tag">Чтение</span>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_emulate</div>
                    <div class="tool-desc">Изменить устройство, язык, часовой пояс и тему во вкладке или сбросить настройки.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Инструкции и ошибки</summary>Меняет окружение без переоткрытия вкладки. Параметры совпадают с emulation у session.start и передаются плоско: viewport{width,height}, deviceScaleFactor, mobile, uaPreset (mobile/desktop/tablet/custom), userAgent, language, timezone, colorScheme, devicePreset. Ответ содержит requested, фактическое environment и warnings; подмена ширины через viewport meta попадает в warnings, а requested содержит только явные поля этого вызова. Явные deviceScaleFactor, language, timezone и colorScheme требуют канала отладки WebView (CDP) и при невозможности возвращают EMULATION_UNSUPPORTED с фактическими active; масштаб пресета рекомендательный и отдаётся в environment.presetScaleAdvisory. Warnings возвращаются один раз в вызвавшем их ответе и не повторяются. Ширина/высота вне 200..10000 или DPR вне 0.5..5 возвращают VIEWPORT_OUT_OF_RANGE без тихого ограничения. Некорректный UA — UA_REJECTED. language задаёт Accept-Language для первого запроса и проверяет navigator.language. timezoneApplied и screenEmulated отражают реальные значения. renderingScale и panelClamped описывают масштаб предпросмотра. overflowX отмечает превышение меньшей из запрошенной и измеренной ширины окна более чем на 1px. Новые профили включают mobile-320x568, mobile-390x844, mobile-430x932, tablet-1024x768, desktop-1440x900 и desktop-1536x864. CDP повторно применяет заданный размер окна. Широкие элементы могут выходить за его границы. Проверяйте фактический размер по cssViewport, а горизонтальное переполнение по documentWidth и overflowX. Значение environment.dpr округляется до четырёх знаков после запятой.</details>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_upload</div>
                    <div class="tool-desc">Выберите для сайта файлы или папку. Сначала проверьте адрес сайта.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Использование и ошибки</summary>Выберите поле или его подпись в свежем снимке. Полный снимок включает скрытые поля. Допустимы 1–100 файлов или одна папка со скрытыми файлами, до 1000 файлов, 16 уровней и 32 МиБ. За пределами каталога MCP нужно подтверждение на телефоне. Сайт может сразу отправить файлы. Проверьте ответ сайта. При BROWSER_UPLOAD_FAILED проверьте путь, тип, размер и поддержку выбора нескольких файлов.</details>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_download</div>
                    <div class="tool-desc">Скачайте файл по ссылке или кнопке с текущей авторизацией. Следите за загрузкой в списке.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Использование и ошибки</summary>Передайте URL файла или выберите ссылку либо кнопку на свежем снимке. Для HTTP возвращаются номер задачи и ожидаемый путь. Итоговое имя смотрите в списке загрузок. Для Blob того же источника до 8 МиБ сразу возвращается путь. При BROWSER_DOWNLOAD_FAILED или тайм-ауте проверьте очередь и папку перед повтором.</details>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_script</div>
                    <div class="tool-desc">Создавайте, проверяйте и устанавливайте скрипты. Запускайте только доверенный код.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Использование и ошибки</summary>Начните с шаблона или списка. Проверка анализирует синтаксис и заголовок. Пробный запуск меняет текущую страницу без установки. Скрипты с особыми правами или зависимостями проверьте и установите, затем обновите обычную вкладку. Чтение кода, запуск и изменения подтверждаются на телефоне. При BROWSER_SCRIPT_FAILED проверьте код, разрешения, совпадения имён и ревизию.</details>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_sweep</div>
                    <div class="tool-desc">Проверить выход за края экрана при разной ширине окна и получить снимки.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Инструкции и ошибки</summary>Подтвердите доступ к вкладке и дождитесь загрузки. По умолчанию проверяются восемь размеров от 320×568 до 1920×1080. Массив viewports принимает от 1 до 8 объектов {width,height} с целыми сторонами от 200 до 4096 и площадью до 8400000 пикселей. Параметр uaPreset принимает mobile, desktop, tablet или auto по умолчанию (mobile при ширине менее 768, иначе desktop). Временные окна по очереди загружают тот же адрес и используют общее хранилище сайта. Исходная вкладка и её эмуляция сохраняются. Проверяйте только страницы, которые можно безопасно загружать повторно. Переход на другой источник прерывает проверку. Индекс ошибки failedIndex начинается с нуля. Лимит времени 30 секунд. Для медленных сайтов выберите меньше размеров. В results указаны размеры окна, документа и overflowX в порядке запроса. issues отмечает переполнение, ранний замер и несовпадение размеров. По умолчанию снимки отключены. При screenshots=true прилагаются снимки JPEG со стороной до 640 пикселей. Нумерация imageIndex начинается с нуля. Снимки могут содержать личные данные.</details>
                    <span class="tool-birth">2026-12-14</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_navigate</div>
                    <div class="tool-desc">Открыть, обновить, остановить или закрыть вкладку. Смена сайта требует полного доступа.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Инструкции и ошибки</summary>Вызывайте команды по очереди. Для перехода open на другой источник требуется полный доступ. Перед emulate дождитесь готовности страницы через wait ready. При потере доступа проверьте session status и заново подтвердите доступ к видимой вкладке через attach.</details>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_snapshot</div>
                    <div class="tool-desc">Прочитать текст, номера элементов и параметры показа, в том числе за пределами экрана.</div>
                    <span class="tool-tag">Чтение</span>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_action</div>
                    <div class="tool-desc">Нажимайте, вводите, выбирайте и листайте. Закрытая метка проверяется ещё раз до нажатия.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Инструкции и ошибки</summary>Нажатие на элемент или метку, ввод, выбор по значению или уникальной подписи, прокрутка. BROWSER_NOT_ACTIONABLE — действие недоступно, BROWSER_INVALID_OPTION — неверный выбор.</details>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_wait</div>
                    <div class="tool-desc">Дождитесь загрузки страницы, появления или исчезновения текста с учётом регистра.</div>
                    <span class="tool-tag">Чтение</span>
                    <details><summary>Инструкции и ошибки</summary>Режим ready ожидает 100% загрузки и готовности текущего документа. Для динамических страниц ожидайте текст с учётом регистра. При пустом результате чтение повторяется, при тайм-ауте загрузки возвращается BROWSER_NOT_READY.</details>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_screenshot</div>
                    <div class="tool-desc">Снять страницу или её часть и выбрать качество. На снимке могут быть личные данные.</div>
                    <span class="tool-tag">Чтение</span>
                    <details><summary>Инструкции и ошибки</summary>В обычном сеансе без параметров сохраняется ограничение длинной стороны до 1280 пикселей с отметкой legacyScale. При эмуляции по умолчанию используются пиксели устройства. Задайте scale=pixel для отключения прежнего масштабирования или scale=css для вывода в CSS-пикселях. fullPage снимает документ по всей высоте, region задаёт область {x,y,width,height} в CSS-пикселях. format принимает png или jpeg, quality от 1 до 100. Целочисленные параметры maxSide (1–8192, по умолчанию 4096) и maxPixels (1–8400000, по умолчанию 8400000) задают пределы длины стороны и общего числа пикселей. Для длинных страниц укажите maxSide=8192, чтобы сохранить больше деталей. Предел размера окна остаётся равным 4096. При уменьшении снимка снижается scaleFactor и выдаётся предупреждение pixel-clamped. Ответ содержит округлённые размеры pixel (минимум один пиксель на сторону), css, dpr, scaleFactor, fullPage, format и capturedAt. Для съёмки всей страницы и областей вне экрана нужен канал отладки WebView (CDP). Если он недоступен, возвращается EMULATION_UNSUPPORTED. Видимые области можно вырезать из локального снимка. При высоком DPR, съёмке всей страницы и областей вне экрана CDP делит изображение на фрагменты по числу выходных пикселей, до 32 фрагментов. Содержимое может меняться между снимками. При превышении лимита уменьшите область.</details>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_inspect</div>
                    <div class="tool-desc">Посмотреть положение, размер, шрифт и цвет элемента, а также параметры страницы.</div>
                    <span class="tool-tag">Чтение</span>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_console</div>
                    <div class="tool-desc">Посмотреть предупреждения и ошибки после подтверждения доступа. Возможны личные данные.</div>
                    <span class="tool-tag">Чтение</span>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_network</div>
                    <div class="tool-desc">Пути ресурсов, время загрузки и коды ответа. Некоторые запросы могут отсутствовать.</div>
                    <span class="tool-tag">Чтение</span>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_browser_extract</div>
                    <div class="tool-desc">Получить до 8000 символов текста страницы.</div>
                    <span class="tool-tag">Чтение</span>
                    <span class="tool-birth">2026-12-13</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_download_add</div>
                    <div class="tool-desc">Добавляет ссылки HTTP, HLS или DASH в очередь загрузки пакетно, с Referer и заголовками; для HLS можно ограничить качество; загрузка идёт в фоне &mdash; прогресс смотрите в списке.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-11-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_download_list</div>
                    <div class="tool-desc">Показывает очередь и завершённые загрузки: прогресс, байты, скорость, состояние, категория и слияние; только чтение.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-11-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_download_control</div>
                    <div class="tool-desc">Управляет одной загрузкой: пауза, продолжение, повтор, вверх очереди, удаление или проверка файла по SHA-256; удаление файла требует подтверждения.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-11-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_write_file</div>
                    <div class="tool-desc">Сохраняет текст в файл телефона, по умолчанию UTF-8 (для старых кодировок её нужно указать); перезапись существующего файла требует явного подтверждения, а системные защищённые каталоги недоступны для записи.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_append</div>
                    <div class="tool-desc">Дописывает в конец файла, не трогая существующее содержимое; многострочный текст можно передать массивом contentChunks, чтобы клиент не экранировал переводы строк; по умолчанию UTF-8 (для старых кодировок её нужно указать).</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_write_file_from</div>
                    <div class="tool-desc">Передаёт файл с компьютера на телефон &mdash; для картинок, архивов и других больших файлов.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_execute_shell</div>
                    <div class="tool-desc">Выполняет системные команды. Для Git, Bash или BusyBox используйте np_termex_run.</div>
                    <span class="tool-tag destructive">Запись</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_python_run</div>
                    <div class="tool-desc">Запуск скриптов с вашего согласия. Расширение использует Python 3.11 в 32-разрядной среде и 3.13 в 64-разрядной.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Инструкции и ошибки</summary>Установите или обновите расширение в настройках терминала. Если его нет и уведомления разрешены, нажмите на уведомление для установки. Для длительных задач задайте async=true. Проверить или отменить задачу можно через np_verify_status.</details>
                    <span class="tool-birth">2026-12-12</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_ffmpeg_run</div>
                    <div class="tool-desc">Обработка аудио, видео и анимаций расширением FFmpeg для терминала с вашего согласия.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Инструкции и ошибки</summary>Передавайте каждый аргумент отдельно. Для путей с пробелами дополнительные кавычки не нужны. Установите или обновите расширение в настройках терминала. Если его нет и уведомления разрешены, нажмите на уведомление для установки. Для длительных задач задайте async=true. Проверить или отменить задачу можно через np_verify_status.</details>
                    <span class="tool-birth">2026-12-18</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_termex_run</div>
                    <div class="tool-desc">Запуск Bash, BusyBox или Git с согласия. Для определённого HTTPS-адреса Git выбирает одну учётную запись, отдавая приоритет репозиторию. Если Git недоступен, обновите TermEx.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Инструкции и ошибки</summary>Не передавайте пароли и токены в аргументах. Git может использовать учётные данные сервера, сохранённые в защищённом хранилище через форму репозитория.</details>
                    <span class="tool-birth">2026-12-19</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_terminal_plugin_list</div>
                    <div class="tool-desc">Показать команды, версии и разрешения MCP для установленных плагинов терминала.</div>
                    <span class="tool-tag">Чтение</span>
                    <details><summary>Инструкции и ошибки</summary>Список включает отключённые команды. Проверьте packageName, available и mcpAuthorized. Включите доверенный плагин в центре плагинов и отметьте MCP рядом с каждой нужной командой. Для локального терминала действует отдельное разрешение. После обновления или переустановки выдайте разрешения заново.</details>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_terminal_plugin_run</div>
                    <div class="tool-desc">Запустить node, npm или другую команду с отдельным разрешением MCP и подтверждением.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Инструкции и ошибки</summary>Выберите доступную команду из np_terminal_plugin_list. Проверьте аргументы, ввод и рабочую папку перед подтверждением. Пример проверки версии Node.js <code>{"command":"node","args":["--version"],"confirm":true}</code>. Команда выполняется с правами плагина. При TERMINAL_PLUGIN_CWD_DENIED проверьте поддержку рабочей папки и доступ к ней.</details>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_linux_run</div>
                    <div class="tool-desc">Подтвердите команду для выбранного дистрибутива Linux или запущенной ВМ Docker.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Инструкции и ошибки</summary>Проверьте доступные среды через np_linux_distros. Если пропустить environment, всегда выбирается alpine независимо от настроек терминала. Для docker сначала запустите ВМ. При LINUX_BUSY проверьте np_linux_vm_status.</details>
                    <span class="tool-birth">2026-12-21</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_linux_distros</div>
                    <div class="tool-desc">Проверьте версии и доступность дистрибутивов Linux без их запуска.</div>
                    <span class="tool-tag">Чтение</span>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_linux_sources</div>
                    <div class="tool-desc">Просмотр источников и хода загрузки Linux или зеркал Docker Hub без обращения к ним.</div>
                    <span class="tool-tag">Чтение</span>
                    <details><summary>Инструкции и ошибки</summary>Укажите среду в environment, например ubuntu или docker. Сохраните полученное значение targetVersion. При STALE_TARGET_VERSION повторите запрос и проверьте изменения.</details>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_linux_manage</div>
                    <div class="tool-desc">С вашего согласия можно проверить и сменить источники загрузки или зеркала Docker Hub, установить, докачать, переустановить или удалить дистрибутив.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Инструкции и ошибки</summary>Укажите id запроса. Из np_linux_sources возьмите тот же environment и актуальный targetVersion. Задайте confirm=true после согласования действия, доступа к сети и изменений на диске.<br>probe принимает первый корректный ответ, configure сохраняет настройки источников. Docker поддерживает только эти действия. Нужны запущенная ВМ и расширение Linux версии 0.3.4 или новее. После обновления перезапустите ВМ.<br>Для установки или докачки дополнительного дистрибутива используйте install. Действия reinstall и uninstall удаляют его данные и требуют отдельного подтверждения confirmDeletion=true. Передайте полученный jobId в np_verify_status и проверьте result.ok=true.</details>
                    <span class="tool-birth">2026-12-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_linux_vm_status</div>
                    <div class="tool-desc">Проверьте состояние ВМ Docker и узнайте, в какой среде Linux выполняется команда.</div>
                    <span class="tool-tag">Чтение</span>
                    <span class="tool-birth">2026-12-22</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_list_installed_apps</div>
                    <div class="tool-desc">Перечисляет установленные на телефоне приложения с поиском и сортировкой по времени или размеру; подходит, чтобы узнать, что установлено, или найти конкретное приложение.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-9">
                <div class="tool-group-title">Вспомогательные инструменты<small>Продолжение страниц и справка по запросу</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_continue</div>
                    <div class="tool-desc">Читает следующую страницу предыдущего результата поиска, списка или локального файла; курсор из nextActions предыдущей страницы нужно копировать дословно и не менять вручную.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_help</div>
                    <div class="tool-desc">Позволяет ИИ по запросу получить полное описание инструмента и тематические справки; по коду ошибки можно узнать официальные рекомендации по устранению.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_get_time_info</div>
                    <div class="tool-desc">Показывает текущее время, дату и часовой пояс телефона &mdash; для планирования задач на устройстве; время компьютера смотрите по часам хоста.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-09-30</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_get_session_stats</div>
                    <div class="tool-desc">Считает число вызовов, время и самые медленные вызовы для поэтапного разбора; реестр рабочих областей доступен и после перезапуска, время фоновых задач показывается отдельно, а диапазон времени вызовов и суммарное время &mdash; раздельно. Локальные файловые вызовы без рабочей области раскрываются отдельно; запросы по окну времени больше не дают легко неверно понятый процент покрытия, а два абсолютных значения &mdash; число вызовов, отнесённых к окну, и число вызовов этого пула на уровне процесса (у локального пула нет отметок времени по каждому вызову); пояснение о локальных вызовах в окне сохраняется даже в компактном режиме.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-10-08</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-10">
                <div class="tool-group-title">Удалённые серверы (SSH/SFTP)<small>По умолчанию выключено; включите в «Группах инструментов»</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_remote_profiles</div>
                    <div class="tool-desc">Показывает сохранённые SFTP-хранилища и SSH-профили терминала (только чтение, без паролей и закрытых ключей): доступные id (sftp:… или ssh:…), хост, порт, пользователь, способ входа и наличие записи о доверии к ключу хоста. При первом подключении к хосту MCP автоматически доверяет ключу и записывает его отпечаток (TOFU); последующее изменение ключа отклоняется.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-12-19</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_ssh_exec</div>
                    <div class="tool-desc">Выполните команду SSH и проверьте лимиты. Удаление подтвердите на телефоне.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Инструкции и ошибки</summary>Синхронные команды выполняются до 50 секунд. С async=true доступно до 10 минут. Передайте jobId в np_verify_status и используйте полученные stdoutOffset и stderrOffset для продолжения чтения вывода.</details>
                        <span class="tool-birth">2026-12-19</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_sftp_delete</div>
                    <div class="tool-desc">Сверьте пути и число объектов на телефоне. После отмены проверьте удалённые пути.</div>
                    <span class="tool-tag destructive">Запись</span>
                    <details><summary>Инструкции и ошибки</summary>dryRun проверяет запрос без подключения. Проверьте список перед отправкой confirm=true. Откройте NP на телефоне и подтвердите удаление в течение 90 секунд после появления списка. Отмена не восстановит уже удалённые файлы.</details>
                        <span class="tool-birth">2026-12-26</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_sftp</div>
                    <div class="tool-desc">SFTP доступен только для чтения каталогов, метаданных и файлов. Относительные пути отсчитываются от начального каталога профиля или от каталога входа, если начальный не задан. Лимит чтения от 1 до 524288 байт, по умолчанию 65536. При наличии NUL или ошибках UTF-8 данные возвращаются в Base64. Этот режим можно задать явно через encoding=base64. Проверяйте encoding и truncated. Правила проверки ключей те же, что для SSH. Читать можно только обычные файлы или ссылки на них. Каналы, сокеты и устройства исключены. Начальное смещение offset задаётся в байтах. Пока truncated равно true, передавайте nextOffset как offset. Для двоичных файлов задайте encoding=base64 и декодируйте каждую часть отдельно. Размер виртуального файла может быть нижней оценкой. Для каталога по умолчанию выводится до 200 записей. Лимит ограничивается диапазоном 1–1000, результат содержит limitApplied и clamped.</div>
                    <span class="tool-tag">Чтение</span>
                        <span class="tool-birth">2026-12-19</span>
                </div>
                    </div>
                </div>
            </div>
        </div>
