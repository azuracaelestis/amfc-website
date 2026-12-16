<?php
// PORT THIS — becomes AMFC's translation source (or is redefined behind t() in helpers.php).
// Keys are structural (never raw copy) so this file survives copy edits without breaking markup.
// zh-Hant-TW only for Phase 1 — see CLAUDE.md "Content & i18n" for why.

return [
    'site.name' => 'AMFC 亞太普惠金融科技',
    'site.description' => 'AMFC 亞太普惠金融科技致力於連結在地需求，提供汽機車貸款、個人貸款等普惠金融服務，以創新、專業、效率、誠信打造更溫暖的金融服務體驗。',
    'site.logo_alt' => 'FUNDS AMFC',

    'nav.about' => '關於我們',
    'nav.services' => '服務項目',
    'nav.news' => '最新消息',
    'nav.investor' => '發行資訊',
    'nav.toggle' => '選單', // aria-label on the mobile hamburger toggle — never visible as text
    'nav.language' => 'Language',
    'nav.lang.zh' => '中文',
    'nav.lang.en' => 'English',
    'nav.lang.ja' => '日本語',
    'nav.lang.id' => 'Indonesian',

    // --- Hero ---
    'home.hero.eyebrow' => 'Financial inclusiveness for a better Asia',
    'home.hero.headline_1' => '連結在地需求',
    'home.hero.headline_2' => '讓日常金融',
    'home.hero.headline_3' => '更溫暖更有力',
    'home.hero.cta' => '立即了解',
    'home.hero.photo_alt' => '一對情侶開心地使用手機',

    // --- Company philosophy ---
    // CORRECTED against the connected Figma file (get_design_context, node 87:44) — the
    // section is actually 4 overlapping/rotated stat cards, not a single stat as first built
    // from the screenshot alone.
    'home.philosophy.eyebrow' => '公司理念',
    'home.philosophy.headline_line1' => '我們以創新、專業、',
    'home.philosophy.headline_line2' => '效率、誠信四項理念',
    // Split into prefix/highlight/suffix so the hand-drawn underline (per feedback) can scope
    // to just "創新、專業、" and "效率、誠信" rather than the full line — the two keys above
    // stay too, in case a future non-highlighted rendering of this headline is ever needed.
    'home.philosophy.headline_line1_prefix' => '我們以',
    'home.philosophy.headline_line1_highlight' => '創新、專業、',
    'home.philosophy.headline_line2_highlight' => '效率、誠信',
    'home.philosophy.headline_line2_suffix' => '四項理念',
    // Mobile-only alternate line break, per feedback ("我們以創新、專業、效率、" / "誠信四項理念" —
    // 3 principles on the first line instead of 2). Desktop keeps the pair above unchanged; see
    // philosophy.php for how the two versions are toggled by breakpoint (CSS display, not PHP,
    // so this stays a single build with no server-side breakpoint detection).
    'home.philosophy.headline_line1_mobile_highlight' => '創新、專業、效率、',
    'home.philosophy.headline_line2_mobile_highlight' => '誠信',
    // icon_alt keys removed with the KSP card re-skin: the four stat-card icons are now purely
    // decorative (alt="" aria-hidden="true" on each <img>, same convention as the hero sparkles
    // and the KSP watermark) since the number+label text already carries the meaning — see
    // philosophy.php.
    'home.philosophy.stat1.tag' => '誠信',
    // Split into three parts (was one 'number' string) so the count-up animation in
    // amfc-2026.js can animate just the numeral while "NT$" and "億+" stay static — see
    // philosophy.php. number_value is consumed as data-count-to, a plain integer, not display
    // text — no thousands separator or other formatting here.
    'home.philosophy.stat1.number_prefix' => 'NT$',
    'home.philosophy.stat1.number_value' => '200',
    'home.philosophy.stat1.number_suffix' => '億+',
    'home.philosophy.stat1.label' => '資產管理總量',
    'home.philosophy.stat2.tag' => '創新',
    'home.philosophy.stat2.number' => 'AI',
    'home.philosophy.stat2.label' => '智能數據風控',
    'home.philosophy.stat3.tag' => '效率',
    'home.philosophy.stat3.number' => '20萬+',
    'home.philosophy.stat3.label' => '用戶誠摯推薦',
    // Was '創新' as-authored in Figma, which duplicated stat2's tag and left 專業 unused. Changed
    // per feedback, so the four cards' tags now cover the four principles named in this section's
    // own headline (創新、專業、效率、誠信) one each, rather than repeating one and dropping another.
    'home.philosophy.stat4.tag' => '專業',
    'home.philosophy.stat4.number' => '20年+',
    'home.philosophy.stat4.label' => '金融實務經驗',

    // --- Funds partnership ---
    'home.funds.logo_alt' => 'Funds Inc 標誌',
    'home.funds.body' => '本公司正式納入日本 Funds Inc 集團體系。Funds Inc 為日本金融科技領域具代表性的企業，長期深耕當地市場，於嚴謹監管架構下累積深厚合規營運與風險管理實務，展現穩健的集團治理能力與跨域整合實力。',

    // --- Services ---
    'home.services.eyebrow' => '服務項目',
    'home.services.headline' => '亞太普惠貸款方案，解決你當下的資金需求',
    'home.services.vehicle.icon_alt' => '汽機車貸款圖示',
    'home.services.vehicle.title' => '汽機車貸款',
    'home.services.vehicle.body' => '名下汽機車就是行動資產，免留車、免繁瑣流程，有車就能貸！',
    'home.services.vehicle.cta' => '了解更多',

    // Vehicle loan page (汽機車貸款) — Figma node 487:400. All figures below that are marked STUB are
    // placeholder numbers from the design, not real product terms; AMFC supplies the real ones.
    'vehicle.page_title' => '汽機車貸款｜亞太普惠金融科技',
    'vehicle.hero.title' => '汽機車貸款',
    'vehicle.hero.subtitle' => '有車就能貸，資金更自在',
    'vehicle.hero.tag.term.label' => '貸款期間',
    'vehicle.hero.tag.term.value' => '22-88期',
    'vehicle.hero.tag.max.label' => '最高貸款金額',
    'vehicle.hero.tag.max.value' => '175萬元',
    'vehicle.tabs.label' => '汽機車貸款章節導覽',
    'vehicle.tabs.features' => '貸款特色',
    'vehicle.tabs.process' => '申貸流程',
    'vehicle.tabs.requirements' => '申請條件',
    'vehicle.tabs.calculator' => '貸款試算',
    'vehicle.tabs.faq' => '常見問題',
    'vehicle.cta.apply' => '線上申請',
    'vehicle.features.title' => '貸款特色介紹',
    'vehicle.features.1.title' => '貸款額度',
    'vehicle.features.1.body' => '最高175萬',
    'vehicle.features.1.alt' => '裝著金幣的錢袋',
    'vehicle.features.2.title' => '貸款期間',
    'vehicle.features.2.body' => '24-88期',
    'vehicle.features.2.alt' => '行事曆',
    'vehicle.features.3.title' => '價格透明',
    'vehicle.features.3.body' => '協助債務整合',
    'vehicle.features.3.alt' => '放大鏡與文件',
    'vehicle.features.4.title' => '通通都免',
    'vehicle.features.4.body' => '免留車、免保人、免查聯徵',
    'vehicle.features.4.alt' => '已核准的汽車',
    'vehicle.process.title' => '申貸流程',
    'vehicle.process.1.title' => '線上申請',
    'vehicle.process.1.body' => '平台客服將提供最適配方案',
    'vehicle.process.1.alt' => '戴耳機的客服人員',
    'vehicle.process.2.title' => '下載APP',
    'vehicle.process.2.body' => '亞太智能貸款',
    'vehicle.process.2.alt' => '顯示應用程式的手機',
    'vehicle.process.3.title' => '簽約審核撥款',
    'vehicle.process.3.body' => '簽約、額度評估、審核通知',
    'vehicle.process.3.alt' => '正在簽署的合約',
    'vehicle.process.4.title' => '對保完成',
    'vehicle.process.4.body' => '最快當天可撥款',
    'vehicle.process.4.alt' => '手持現金的客戶',
    'vehicle.requirements.title' => '申請條件',
    'vehicle.requirements.1' => '20歲以上本國人',
    'vehicle.requirements.1.alt' => '舉起手臂的年輕男性',
    'vehicle.requirements.2' => '目前正職半年以上',
    'vehicle.requirements.2.alt' => '使用筆電工作的上班族',
    'vehicle.requirements.3' => '車齡出廠10年內',
    'vehicle.requirements.3.alt' => '藍色汽車',
    'vehicle.calc.title' => '試算看看',
    'vehicle.calc.want' => '我想算',
    'vehicle.calc.kind.car' => '汽車',
    'vehicle.calc.kind.motorcycle' => '機車',
    'vehicle.calc.type' => '類型',
    'vehicle.calc.type.used' => '中古車',
    'vehicle.calc.amount' => '貸款金額',
    'vehicle.calc.amount.min' => '15萬',
    'vehicle.calc.amount.max' => '175萬',
    'vehicle.calc.term' => '貸款期數',
    'vehicle.calc.term.min' => '36個月',
    'vehicle.calc.term.max' => '88個月',
    'vehicle.calc.note' => '實際金額請與專員客服聯繫',
    'vehicle.calc.result.title' => '試算結果',
    'vehicle.calc.result.label' => '每月只需要繳',
    'vehicle.calc.result.unit' => '元',
    'vehicle.rates.title' => '貸款資訊說明',
    'vehicle.rates.term.value' => '36–48 期',
    'vehicle.rates.term.label' => '還款期間 3–4 年',
    'vehicle.rates.apr.label' => '年百分率',
    'vehicle.rates.apr.value' => '最高 16.00%',
    'vehicle.rates.table.item' => '項目',
    'vehicle.rates.table.amount' => '金額',
    'vehicle.rates.row.principal.label' => '貸款金額',
    'vehicle.rates.row.principal.value' => 'NT$150,000',
    'vehicle.rates.row.term.label' => '貸款期間',
    'vehicle.rates.row.term.value' => '36 期',
    'vehicle.rates.row.rate.label' => '年利率',
    'vehicle.rates.row.rate.value' => '15.99%',
    'vehicle.rates.row.monthly.label' => '每月還款',
    'vehicle.rates.row.monthly.value' => 'NT$5,272',
    'vehicle.rates.row.interest.label' => '利息總額',
    'vehicle.rates.row.interest.value' => 'NT$39,792',
    'vehicle.rates.row.total.label' => '總還款金額',
    'vehicle.rates.row.total.value' => 'NT$189,792',
    'vehicle.rates.note' => '※ 年利率介於 12.00%-15.99%。經銷商仲介及平台徵審服務費另計，通常為申辦金額的 5%-15%，實際費用及給付方式依雙方約定。實際核貸條件依個別審核結果為準。',
    'vehicle.contact.title' => '請專人與我聯繫',
    'vehicle.contact.subtitle' => '留下個人資訊，我們將儘速與您聯繫',
    'vehicle.contact.name' => '姓名',
    'vehicle.contact.age' => '年齡',
    'vehicle.contact.labor' => '勞保投保狀態',
    // STUB — the Figma frame shows the 勞保投保狀態 field as a dropdown but not its options.
    'vehicle.contact.labor.placeholder' => '請選擇',
    'vehicle.contact.labor.yes' => '有投保勞保',
    'vehicle.contact.labor.no' => '未投保勞保',
    'vehicle.contact.phone' => '電話',
    'vehicle.contact.email' => '電子信箱',
    'vehicle.contact.consent' => '亞太普惠茲依據「個人資料保護法」等相關法令之規定蒐集、處理、利用取得之個人資料，相關權利及完整說明請先詳閱本公司官網「隱私權聲明」，當您填寫資料完成送出時， 即表示您已充分了解並同意本公司將開始蒐集與處理您的個人資料。',
    'vehicle.contact.submit' => '確認送出',
    'vehicle.contact.image_alt' => '拿著手機收到訊息的客戶',
    'vehicle.faq.title' => '常見問題',
    'vehicle.faq.1.q' => '亞太智能貸款汽機貸是什麼？',
    'vehicle.faq.1.a' => '『亞太普惠智能貸款』為一款專為提升貸款體驗設計的APP，整合OCR、大數據信用評分、線上電子簽約技術、AIbot審查技術及帳務還款功能等，可以準確快速地於線上完成風險審查評估及貸款仲介申請與核貸。提供您名下的機車或汽車，即可進行資金周轉，立即聯繫官方客服提出線上申請，下載APP立即完成資金需求。',
    'vehicle.faq.2.q' => '亞太智能貸款汽機貸條件有哪些？',
    // Two paragraphs: faq.php renders each "\n"-separated line as its own <p>.
    'vehicle.faq.2.a' => "亞太智能貸款汽機車貸款整體申請門檻相對友善，只要您符合基本條件，即有機會順利申請通過。只要名下持有未設定動產擔保的汽車或機車，且車齡在10年以下，即可提出申請。\n此外，貸款額度與方案會依據您的車種、車況及市場價值進行評估，因此不同車輛可申請的金額也會有所差異 。整體而言，只要具備合適車輛條件，申請流程相對簡便，過件機會也相對提高。",
    'vehicle.faq.3.q' => '亞太智能貸款汽機貸額度/利率多少？',
    // Lines starting with "• " become <li>s of one list (see faq.php).
    'vehicle.faq.3.a' => "• 汽機車貸額度：新台幣 15 -175萬元。\n• 貸款利率：最高 15.99%\n• 期數：36 / 48 / 60 / 72 / 84 / 88 期",
    'vehicle.faq.4.q' => '亞太智能貸款汽機車貸申請流程？',
    'vehicle.faq.4.a' => "步驟一：聯繫官方客服，提出線上申請需求，平台將會提供最適配方案\n步驟二：下載亞太智能貸款APP，完成線上簽約，只要幾分鐘就能完成申請\n步驟三：等待審核結果通知，從資料審核、額度評估、撥款流程一站式在APP內即時查詢\n步驟四：對保完成後最快當天可撥款",
    'vehicle.faq.5.q' => '亞太智能貸款汽機車貸的優勢是什麼？',
    'vehicle.faq.5.a' => "亞太智能貸款的汽機車貸款具備多項優勢，提供更彈性且便利的資金解決方案。首先，申請過程免留車，您在貸款期間仍可正常使用愛車，不影響日常生活；同時免保人，降低申請門檻，流程更加簡便。此外，亦提供免查聯徵機制，減少對個人信用紀錄的影響。\n在費用方面，採取價格透明原則，所有利率與相關費用皆清楚揭露，避免隱藏成本，讓您安心申請。另亦提供債務整合方案，協助您整併多筆負債、降低還款壓力，優化整體財務結構。整體而言，亞太智能貸款的汽機車貸款兼具彈性、便利與透明，提供您資金需求的融資選擇。",

    /* 個人貸款 page (Figma 496:88) */
    'personal.page_title' => '個人貸款｜亞太普惠金融科技',
    'personal.hero.title' => '個人貸款',
    'personal.hero.subtitle.1' => '彈性資金 靈活周轉',
    'personal.hero.subtitle.2' => '資金不卡關，安心周轉',
    'personal.hero.tag.term.label' => '貸款期間',
    'personal.hero.tag.term.value' => '24-30 期',
    'personal.hero.tag.max.label' => '最高貸款金額',
    'personal.hero.tag.max.value' => '12 萬元',
    'personal.tabs.label' => '個人貸款章節導覽',
    'personal.tabs.features' => '貸款特色',
    'personal.tabs.process' => '申貸流程',
    'personal.tabs.requirements' => '申請條件',
    'personal.tabs.calculator' => '貸款試算',
    'personal.tabs.faq' => '常見問題',
    'personal.cta.apply' => '線上申請',
    'personal.features.title' => '貸款特色介紹',
    'personal.features.1.title' => '貸款額度',
    'personal.features.1.body' => '最高12萬',
    'personal.features.1.alt' => '裝著金幣的錢袋',
    'personal.features.2.title' => '貸款期間',
    'personal.features.2.body' => '24-30期',
    'personal.features.2.alt' => '行事曆',
    'personal.features.3.title' => '價格透明',
    'personal.features.3.body' => '月付低於5000',
    'personal.features.3.alt' => '放大鏡與文件',
    'personal.features.4.title' => '純借貸',
    'personal.features.4.body' => '無需任何抵押即可融資',
    'personal.features.4.alt' => '握手',
    'personal.process.title' => '申貸流程',
    'personal.process.1.title' => '線上申請',
    'personal.process.1.body' => '平台客服將提供最適配方案',
    'personal.process.1.alt' => '戴耳機的客服人員',
    'personal.process.2.title' => '下載APP',
    'personal.process.2.body' => '亞太智能貸款',
    'personal.process.2.alt' => '顯示應用程式的手機',
    'personal.process.3.title' => '簽約審核撥款',
    'personal.process.3.body' => '簽約、額度評估、審核通知',
    'personal.process.3.alt' => '正在簽署的合約',
    'personal.process.4.title' => '對保完成',
    'personal.process.4.body' => '最快當天可撥款',
    'personal.process.4.alt' => '手持現金的客戶',
    'personal.requirements.title' => '申請條件',
    'personal.requirements.1' => '20歲以上本國人',
    'personal.requirements.1.alt' => '舉起手臂的年輕女性',
    'personal.requirements.2' => '目前正職半年以上',
    'personal.requirements.2.alt' => '使用筆電工作的上班族',
    'personal.requirements.3' => '有穩定收入',
    'personal.requirements.3.alt' => '拿著平板與金幣的上班族',
    'personal.calc.title' => '試算看看',
    'personal.calc.want' => '我想貸...',
    'personal.calc.amount' => '貸款金額',
    'personal.calc.amount.min' => '10萬',
    'personal.calc.amount.max' => '12萬',
    'personal.calc.term' => '貸款期數',
    'personal.calc.term.min' => '24個月',
    'personal.calc.term.max' => '30個月',
    'personal.calc.note' => '實際金額請與專員客服聯繫',
    'personal.calc.result.title' => '試算結果',
    'personal.calc.result.label' => '每月只需要繳',
    'personal.calc.result.unit' => '元',
    'personal.rates.title' => '貸款資訊說明',
    'personal.rates.term.value' => '24-30 期',
    'personal.rates.term.label' => '還款期間 2-2.5 年',
    'personal.rates.apr.label' => '年百分率',
    'personal.rates.apr.value' => '最高 16.00%',
    'personal.rates.table.item' => '項目',
    'personal.rates.table.amount' => '金額',
    'personal.rates.row.principal.label' => '貸款金額',
    'personal.rates.row.principal.value' => 'NT$120,000',
    'personal.rates.row.term.label' => '貸款期間',
    'personal.rates.row.term.value' => '30 期',
    'personal.rates.row.rate.label' => '年利率',
    'personal.rates.row.rate.value' => '15.99%',
    'personal.rates.row.monthly.label' => '每月還款',
    'personal.rates.row.monthly.value' => 'NT$4,878',
    'personal.rates.row.interest.label' => '利息總額',
    'personal.rates.row.interest.value' => 'NT$26,340',
    'personal.rates.row.total.label' => '總還款金額',
    'personal.rates.row.total.value' => 'NT$146,340',
    'personal.rates.note' => '※ 年利率介於 12.00%-15.99%。經銷商仲介及平台徵審服務費另計，通常為申辦金額的 5%-15%，實際費用及給付方式依雙方約定。實際核貸條件依個別審核結果為準。',
    'personal.contact.title' => '請專人與我聯繫',
    'personal.contact.subtitle' => '留下個人資訊，我們將儘速與您聯繫',
    'personal.contact.name' => '姓名',
    'personal.contact.age' => '年齡',
    'personal.contact.labor' => '勞保投保狀態',
    'personal.contact.labor.placeholder' => '請選擇',
    'personal.contact.labor.yes' => '有投保勞保',
    'personal.contact.labor.no' => '未投保勞保',
    'personal.contact.phone' => '電話',
    'personal.contact.email' => '電子信箱',
    'personal.contact.consent' => '亞太普惠茲依據「個人資料保護法」等相關法令之規定蒐集、處理、利用取得之個人資料，相關權利及完整說明請先詳閱本公司官網「隱私權聲明」，當您填寫資料完成送出時， 即表示您已充分了解並同意本公司將開始蒐集與處理您的個人資料。',
    'personal.contact.submit' => '確認送出',
    'personal.contact.image_alt' => '拿著手機收到訊息的客戶',
    'personal.faq.title' => '常見問題',
    'personal.faq.1.q' => '亞太智能貸款個人貸是什麼？',
    'personal.faq.1.a' => "『亞太普惠智能貸款』為一款專為提升貸款體驗設計的APP，整合OCR、大數據信用評分、線上電子簽約技術、AIbot審查技術及帳務還款功能等，可以準確快速地於線上完成風險審查評估及貸款仲介申請與核貸。無需提供手機融資，即可進行資金周轉，立即聯繫官方客服提出線上申請，下載APP立即完成資金需求。",
    'personal.faq.2.q' => '亞太智能貸款個人信貸好過件嗎？',
    'personal.faq.2.a' => "以普惠金融為目的，相較於傳統金融體系，您可以在這更容易滿足您的資金需求。亞太智能貸款提供相對彈性的申請條件，並透過多元化的審核機制評估您的信用狀況，不再著重於傳統財力證明，也會綜合考量您的收入穩定性與還款能力，提升整體核准的可能性。同時，申請流程簡便、審核效率高，讓您能更快速取得所需資金。",
    'personal.faq.3.q' => '亞太智能貸款個人貸額度/利率多少？',
    'personal.faq.3.a' => "• 個人信貸額度：新台幣 10 -12萬元。\n• 貸款利率：最高 15.99%\n• 期數： 24 / 30期",
    'personal.faq.4.q' => '亞太智能貸款個人貸申請流程？',
    'personal.faq.4.a' => "步驟一：聯繫官方客服，提出線上申請需求，平台將會提供最適配方案\n步驟二：下載亞太智能貸款APP，完成線上簽約，只要幾分鐘就能完成申請\n步驟三：等待審核結果通知，從資料審核、額度評估、撥款流程一站式在APP內即時查詢\n步驟四：對保完成後最快當天可撥款",
    'personal.faq.5.q' => '亞太智能貸款個人貸的優勢是什麼？',
    'personal.faq.5.a' => "亞太智能貸款提供的是純信用借貸服務，與市面上多數需以手機或其他資產作為標的物進行融資的模式不同，您無需提供實體抵押品即可申請，資金用途更具彈性與自由度。同時，產品採取價格透明機制，所有費用與利率清楚揭露，避免隱藏成本；申請過程亦免查聯徵紀錄，降低對個人信用評分的影響。整體而言，亞太智能貸款在申請門檻、流程便利性及資金取得效率上，提供更為友善且靈活的融資選擇。",
    'home.services.personal.icon_alt' => '個人貸款圖示',
    'home.services.personal.title' => '個人貸款',
    'home.services.personal.body' => '生活臨時資金需求，不用請假跑銀行！專人服務，線上申請，快速審核，進度即時推播一手掌握',
    'home.services.personal.cta' => '了解更多',

    // --- Trust / compliance ---
    // CORRECTED entity name: 瑞源證券投資顧問股份有限公司 (Swiss Wealth Securities Investment
    // Consulting Co., LTD) — an earlier pass had this wrong from misreading a small screenshot;
    // confirmed both from the Figma source text AND the real badge logo image itself.
    'home.trust.headline_line1' => '以專業與合規，',
    'home.trust.headline_line2' => '打造值得信賴的金融服務',
    // Mobile-only alternate line break, per feedback — same pattern as the KSP headline's own
    // mobile split (see philosophy.php / .amfc-philosophy__heading-lines--mobile): desktop
    // keeps the pair above unchanged, toggled by breakpoint via CSS display in trust.php.
    'home.trust.headline_mobile_line1' => '以專業與合規， 打造值得信賴',
    'home.trust.headline_mobile_line2' => '的金融服務',
    'home.trust.body' => '本公司已加入臺灣金融科技協會（TFTA），取得 ISO 國際認證（ISO 27001 及 ISO 27701），並與瑞源證券投資顧問股份有限公司攜手合作，持續以專業標準、資訊安全與合規管理，提供值得信賴的金融服務。',
    'home.trust.badge.tfta_alt' => 'TFTA 台灣金融科技協會',
    'home.trust.badge.ias_iaf_alt' => 'IAS / IAF 國際認證標誌',
    'home.trust.badge.entity_alt' => '瑞源證券投資顧問股份有限公司 Swiss Wealth Securities Investment Consulting Co., LTD',

    // --- App download ---
    'home.app.photo_alt' => '手拿咖啡與手機的生活情境照',
    'home.app.headline' => '手頭吃緊？神隊友KingDo桑來救援！',
    'home.app.body' => '隨時申請，快速核准，即刻撥款',
    'home.app.cta' => '下載App',
    'home.app.google_play_alt' => 'Google Play 下載',
    'home.app.app_store_alt' => 'App Store 下載',

    // --- Investor relations ---
    'home.investor.photo_alt' => '手持平板檢視投資圖表',
    'home.investor.headline' => '發行資訊',
    'home.investor.body' => '提供亞太普惠私募公司債之相關資訊整理與導引。僅供資訊查詢，並非對外進行廣告、要約或勸誘投資或認購，亦不受理任何公開認購或投資申請。',
    'home.investor.cta' => '了解更多',

    // --- 3-card grid ---
    'home.news.heading' => '最新消息', // section's own heading (Figma node 96:926) — distinct from
                                       // the per-card alt text below and from nav.news, which
                                       // happens to share the same string for an unrelated element
    // Cards are single flattened illustration images with text baked in (confirmed via Figma
    // source — no separate title/icon layers), so alt text carries the full meaning, no
    // separate per-card heading markup needed.
    'home.grid.media.alt' => '媒體報導：插畫，一人拿著印有 NEWS 的報紙',
    'home.grid.event.alt' => '活動花絮：插畫，一人揮手歡呼',
    'home.grid.antifraud.alt' => '防詐騙公告：插畫，一人講電話並面露疑惑',

    // --- Footer ---
    'footer.col.about.title' => '關於我們',
    'footer.col.about.item1' => '關於亞太普惠',
    'footer.col.about.item2' => '大事紀',
    'footer.col.about.item3' => '企業永續', // was missing entirely — confirmed via Figma (node 87:84)
    'footer.col.about.item4' => '人才招募',
    'footer.col.services.title' => '服務介紹',
    'footer.col.services.item1' => '汽機車貸款',
    'footer.col.services.item2' => '個人貸款',
    'footer.col.services.item3' => '逗陣貸', // was missing entirely — confirmed via Figma (node 87:87)
    'footer.col.investor.title' => '投資人資訊',
    'footer.col.investor.item1' => '發行資訊',
    'footer.col.news.title' => '最新訊息', // as-authored in Figma footer (nav uses "最新消息" — the source design itself uses two different strings)
    'footer.col.news.item1' => '活動花絮',
    'footer.col.news.item2' => '媒體報導',
    'footer.col.antifraud.title' => '防詐騙專區',
    'footer.col.antifraud.item1' => '防詐騙公告', // was reusing the title string — confirmed via Figma (node 87:95) this is separate copy
    'footer.col.app.title' => '亞太普惠APP',
    'footer.col.app.item1' => '亞太普惠智能貸款',
    'footer.col.app.item2' => '逗陣貸',
    'footer.col.app.item3' => '亞太普惠帳單',
    'footer.col.contact.title' => '聯絡我們',
    // Contact details below are now sourced from the connected Figma file's text nodes
    // (get_design_context, node 87:44) rather than transcribed off a screenshot — still worth
    // a final check against AMFC's own source before shipping, since it's factual business info,
    // but this replaces the earlier screenshot-transcription which had the Taiwan unit number wrong.
    'footer.contact.customer_service.title_zh' => '客戶服務',
    'footer.contact.customer_service.title_en1' => 'Customer',
    'footer.contact.customer_service.title_en2' => 'Service',
    'footer.contact.customer_service.phone' => '(886) 2 6604 0880',
    'footer.contact.customer_service.hours_zh' => '平日 09:00-18:00 / ',
    'footer.contact.customer_service.hours_en' => 'Business Hour 9:00-18:00',
    'footer.contact.taiwan.title_zh' => '臺灣據點',
    'footer.contact.taiwan.title_en' => 'Taiwan Office',
    'footer.contact.taiwan.address_zh' => '104439 台北市中山區德惠街9-1號B2',
    'footer.contact.taiwan.address_en' => 'B2., No. 9-1, Dehui St., Zhongshan Dist., Taipei City, 104439, Taiwan (R.O.C)',
    // Mobile-only, confirmed via the Figma mobile frame (node 145:598) — replaces the romanized
    // address on that breakpoint, not shown on desktop.
    'footer.contact.taiwan.company_name' => '亞太普惠金融科技股份有限公司',
    'footer.contact.japan.title_zh' => '日本據點',
    'footer.contact.japan.title_en' => 'Japan Office',
    'footer.contact.japan.address_zh' => '〒530-0017大阪府大阪市北区角田町8-47 阪急グランドビル26階',
    'footer.contact.japan.address_en' => 'Hankyu Grand Building, 26F 8−47 Kakuda-cho, Kita Ward Osaka 530-0017 Japan',
    // Mobile-only, confirmed via the Figma mobile frame (node 145:601) — same role as
    // taiwan.company_name above.
    'footer.contact.japan.company_name_en' => 'AMFC JAPAN',
    'footer.logo_alt' => 'FUNDS AMFC',
    // Mobile-only legal line, confirmed via the Figma mobile frame (node 145:614/145:615) — no
    // equivalent exists in the desktop footer's own Figma node, so not ported there yet.
    'footer.legal.copyright' => '©2026 FUNDS AMFC 亞太普惠金融科技 版權所有',
    'footer.legal.privacy' => '隱私權聲明',
];
