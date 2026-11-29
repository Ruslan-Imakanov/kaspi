<?php
/**
 * Настройки сайта (Внешний вид → Настроить → «Настройки сайта BIG-A»).
 * Текстовые поля с флагом i18n хранятся отдельно для каждого языка: ключ_ru, ключ_kz, ключ_en.
 * Значения по умолчанию — реальный контент сайта, поэтому тема работает «из коробки».
 *
 * @package big-a
 */

defined( 'ABSPATH' ) || exit;

function biga_options_schema() {
	static $schema = null;
	if ( null !== $schema ) {
		return $schema;
	}
	$schema = [
		'hero'     => [
			'title'  => 'Главная: первый экран',
			'fields' => [
				'hero_eyebrow' => [ 'label' => 'Надзаголовок', 'i18n' => true, 'default' => [
					'ru' => 'BIG-A · Проектирование · Строительство · Ремонт',
					'kz' => 'BIG-A · Жобалау · Құрылыс · Жөндеу',
					'en' => 'BIG-A · Design · Construction · Renovation',
				] ],
				'hero_title'   => [ 'label' => 'Заголовок', 'i18n' => true, 'type' => 'textarea', 'default' => [
					'ru' => 'Строим под ключ — от проекта до сдачи объекта',
					'kz' => 'Жобалаудан бастап нысанды тапсыруға дейін — бәрін өзіміз атқарамыз',
					'en' => 'Turnkey construction — from design to handover',
				] ],
				'hero_text'    => [ 'label' => 'Текст', 'i18n' => true, 'type' => 'textarea', 'default' => [
					'ru' => 'Проектируем, строим и ремонтируем коммерческие и частные объекты любой сложности. Работаем по фиксированной смете, в срок и с гарантией качества.',
					'kz' => 'Кез келген күрделіліктегі коммерциялық және жеке нысандарды жобалаймыз, саламыз және жөндейміз. Белгіленген смета бойынша, уақытында және сапа кепілдігімен жұмыс істейміз.',
					'en' => 'We design, build and renovate commercial and private properties of any complexity. Fixed estimate, on schedule, with guaranteed quality.',
				] ],
				'hero_chips'   => [ 'label' => 'Плашки (каждая с новой строки)', 'i18n' => true, 'type' => 'textarea', 'default' => [
					'ru' => "С 2007 года\n150+ реализованных проектов\nФиксированная смета",
					'kz' => "2007 жылдан бері\n150+ жүзеге асырылған жоба\nБелгіленген смета",
					'en' => "Since 2007\n150+ completed projects\nFixed estimate",
				] ],
				'hero_note'    => [ 'label' => 'Подпись под кнопками', 'i18n' => true, 'default' => [
					'ru' => 'Перезвоним в течение рабочего дня и рассчитаем стоимость работ.',
					'kz' => 'Жұмыс күні ішінде қоңырау шалып, жұмыс құнын есептейміз.',
					'en' => 'We will call you back within a business day with a cost estimate.',
				] ],
				'hero_image'   => [ 'label' => 'Фоновое изображение', 'type' => 'media', 'default' => 0 ],
				'hero_project' => [ 'label' => 'Проект в карточке (пусто — последний «избранный»)', 'type' => 'project', 'default' => 0 ],
			],
		],
		'stats'    => [
			'title'  => 'Цифры',
			'desc'   => 'Токен {years} подставляет число лет с 2007 года, {years_word} — слово «год/года/лет».',
			'fields' => [
				'stat1_value' => [ 'label' => 'Цифра 1', 'default' => '{years}' ],
				'stat1_label' => [ 'label' => 'Подпись 1', 'i18n' => true, 'default' => [
					'ru' => '{years_word} на рынке Казахстана',
					'kz' => 'жыл Қазақстан нарығында',
					'en' => '{years_word} on the Kazakhstan market',
				] ],
				'stat2_value' => [ 'label' => 'Цифра 2', 'default' => '150+' ],
				'stat2_label' => [ 'label' => 'Подпись 2', 'i18n' => true, 'default' => [
					'ru' => 'реализованных проектов',
					'kz' => 'жүзеге асырылған жоба',
					'en' => 'completed projects',
				] ],
				'stat3_value' => [ 'label' => 'Цифра 3', 'default' => '10+' ],
				'stat3_label' => [ 'label' => 'Подпись 3', 'i18n' => true, 'default' => [
					'ru' => 'направлений работ — от проекта до озеленения',
					'kz' => 'жұмыс бағыты — жобалаудан көгалдандыруға дейін',
					'en' => 'types of work — from design to landscaping',
				] ],
			],
		],
		'about'    => [
			'title'  => 'О компании (блок)',
			'fields' => [
				'about_title'  => [ 'label' => 'Заголовок', 'i18n' => true, 'default' => [
					'ru' => 'Надёжный подрядчик с 2007 года',
					'kz' => '2007 жылдан бергі сенімді мердігер',
					'en' => 'A reliable contractor since 2007',
				] ],
				'about_text'   => [ 'label' => 'Текст', 'i18n' => true, 'type' => 'textarea', 'default' => [
					'ru' => 'Строительная компания BIG-A работает с 2007 года и зарекомендовала себя как серьёзный и надёжный подрядчик: стабильная работа, высокий уровень качества и индивидуальный подход к каждому проекту и заказчику. Проектирование, строительство, составление и согласование сметы мы берём на себя.',
					'kz' => 'BIG-A құрылыс компаниясы 2007 жылдан бері жұмыс істейді және өзін сенімді мердігер ретінде көрсетті: тұрақты жұмыс, жоғары сапа және әр жоба мен тапсырыс берушіге жеке көзқарас. Жобалауды, құрылысты, сметаны құру мен келісуді өзімізге аламыз.',
					'en' => 'BIG-A has been operating since 2007 and has earned a reputation as a serious and reliable contractor: stable work, high quality and an individual approach to every project and client. We take care of design, construction, estimates and approvals.',
				] ],
				'about_points' => [ 'label' => 'Пункты (каждый с новой строки)', 'i18n' => true, 'type' => 'textarea', 'default' => [
					'ru' => "Работы под ключ — от проектирования до сдачи объекта в эксплуатацию\nФиксированная смета — цена не меняется без вашего согласия\nСертифицированные материалы и проверенные поставщики\nКвалифицированные бригады, которые регулярно повышают квалификацию",
					'kz' => "Кілтін тапсыруға дейінгі жұмыс — жобалаудан нысанды пайдалануға беруге дейін\nБелгіленген смета — баға сіздің келісіміңізсіз өзгермейді\nСертификатталған материалдар мен тексерілген жеткізушілер\nБіліктілігін үнемі арттыратын тәжірибелі бригадалар",
					'en' => "Turnkey work — from design to commissioning\nFixed estimate — the price never changes without your consent\nCertified materials and trusted suppliers\nQualified crews with regular professional training",
				] ],
				'about_image'  => [ 'label' => 'Изображение', 'type' => 'media', 'default' => 0 ],
			],
		],
		'why'      => [
			'title'  => 'Преимущества',
			'desc'   => 'Каждая строка: Заголовок | Текст',
			'fields' => [
				'why_items' => [ 'label' => 'Преимущества', 'i18n' => true, 'type' => 'textarea', 'default' => [
					'ru' => "Гарантированное качество | Не экономим на качестве: работаем только с надёжными поставщиками, проверенными годами, и опытными бригадами.\nПрозрачность | Расписываем все работы и их стоимость. Сумма, названная в начале строительства, фиксируется и не меняется без вашего решения.\nПартнёрство | Учитываем специфику вашего бизнеса и условия региона, выстраиваем взаимовыгодное сотрудничество.\nЛицензия на работы | Работаем в соответствии со строительными стандартами и нормами. Технологии и материалы имеют официальные сертификаты.\nВысокая скорость | Бесперебойные поставки материалов и слаженная работа бригад позволяют выполнять работы в кратчайшие сроки.\nОптимальная цена | Цены конкурентоспособны и соответствуют качеству — вам не придётся переплачивать.",
					'kz' => "Кепілдендірілген сапа | Сападан үнемдемейміз: жылдар бойы тексерілген сенімді жеткізушілермен және тәжірибелі бригадалармен ғана жұмыс істейміз.\nАшықтық | Барлық жұмыстар мен олардың құнын толық жазып береміз. Құрылыс басында айтылған сома бекітіледі және сіздің шешіміңізсіз өзгермейді.\nСеріктестік | Бизнесіңіздің ерекшелігі мен өңір жағдайын ескеріп, өзара тиімді ынтымақтастық құрамыз.\nЖұмысқа лицензия | Құрылыс стандарттары мен нормаларына сәйкес жұмыс істейміз. Технологиялар мен материалдардың ресми сертификаттары бар.\nЖоғары жылдамдық | Материалдардың үздіксіз жеткізілуі және бригадалардың үйлесімді жұмысы жұмысты ең қысқа мерзімде орындауға мүмкіндік береді.\nОңтайлы баға | Бағалар бәсекеге қабілетті және сапаға сай — артық төлеудің қажеті жоқ.",
					'en' => "Guaranteed quality | We never cut corners: we work only with reliable suppliers proven over the years and with experienced crews.\nTransparency | We itemise every task and its cost. The price agreed at the start is fixed and changes only if you decide so.\nPartnership | We take into account the specifics of your business and the region to build mutually beneficial cooperation.\nLicensed work | We work in line with construction standards and regulations. Our technologies and materials are officially certified.\nHigh speed | Uninterrupted supply of materials and well-coordinated crews let us complete work in the shortest possible time.\nOptimal price | Competitive prices that fully match the quality — you never overpay.",
				] ],
			],
		],
		'process'  => [
			'title'  => 'Этапы работы',
			'desc'   => 'Каждая строка: Заголовок | Текст',
			'fields' => [
				'process_items' => [ 'label' => 'Этапы', 'i18n' => true, 'type' => 'textarea', 'default' => [
					'ru' => "Заявка и консультация | Обсуждаем задачу, сроки и бюджет, отвечаем на вопросы.\nПроект и смета | Готовим проектную документацию и подробную смету с фиксированной ценой.\nДоговор | Фиксируем сроки, этапы и стоимость работ в договоре.\nСтроительство | Выполняем работы своими бригадами и контролируем качество на каждом этапе.\nСдача объекта | Сдаём объект в эксплуатацию и помогаем с документами.",
					'kz' => "Өтінім және кеңес | Міндетті, мерзімді және бюджетті талқылап, сұрақтарға жауап береміз.\nЖоба және смета | Жобалық құжаттаманы және бекітілген бағасы бар толық сметаны дайындаймыз.\nШарт | Жұмыс мерзімін, кезеңдерін және құнын шартта бекітеміз.\nҚұрылыс | Жұмысты өз бригадаларымызбен орындап, әр кезеңде сапаны бақылаймыз.\nНысанды тапсыру | Нысанды пайдалануға тапсырып, құжаттарды рәсімдеуге көмектесеміз.",
					'en' => "Request & consultation | We discuss the task, timeline and budget and answer your questions.\nDesign & estimate | We prepare the design documentation and a detailed fixed-price estimate.\nContract | Deadlines, stages and cost are fixed in the contract.\nConstruction | Our own crews carry out the work with quality control at every stage.\nHandover | We commission the property and help with the paperwork.",
				] ],
			],
		],
		'cta'      => [
			'title'  => 'Блок заявки',
			'fields' => [
				'cta_title' => [ 'label' => 'Заголовок', 'i18n' => true, 'default' => [
					'ru' => 'Расскажите о вашем объекте',
					'kz' => 'Нысаныңыз туралы айтып беріңіз',
					'en' => 'Tell us about your project',
				] ],
				'cta_text'  => [ 'label' => 'Текст', 'i18n' => true, 'type' => 'textarea', 'default' => [
					'ru' => 'Оставьте заявку — менеджер свяжется с вами, уточнит задачу и рассчитает стоимость работ.',
					'kz' => 'Өтінім қалдырыңыз — менеджер сізбен хабарласып, міндетті нақтылайды және жұмыс құнын есептейді.',
					'en' => 'Leave a request — our manager will contact you, clarify the details and estimate the cost.',
				] ],
				'cta_image' => [ 'label' => 'Фоновое изображение', 'type' => 'media', 'default' => 0 ],
			],
		],
		'contacts' => [
			'title'  => 'Контакты',
			'fields' => [
				'phones'       => [ 'label' => 'Телефоны (каждый с новой строки, первый — в шапке)', 'type' => 'textarea', 'default' => "+7 (727) 333-19-67\n+7 (777) 110-65-11\n+7 (777) 223-15-03\n+7 (701) 925-48-79" ],
				'emails'       => [ 'label' => 'Email (каждый с новой строки)', 'type' => 'textarea', 'default' => "manager@big-a.kz\naveryanov@big-a.kz" ],
				'address'      => [ 'label' => 'Адрес', 'i18n' => true, 'default' => [
					'ru' => 'г. Алматы, ул. Байзакова, 125/185, офис 908',
					'kz' => 'Алматы қ., Байзақов к-сі, 125/185, 908-кеңсе',
					'en' => '125/185 Baizakov St., office 908, Almaty',
				] ],
				'hours'        => [ 'label' => 'Режим работы (пусто — не показывать)', 'i18n' => true, 'default' => [ 'ru' => '', 'kz' => '', 'en' => '' ] ],
				'whatsapp'     => [ 'label' => 'WhatsApp: номер в формате 77771234567 (пусто — скрыть)', 'default' => '' ],
				'telegram'     => [ 'label' => 'Telegram: ссылка https://t.me/… (пусто — скрыть)', 'type' => 'url', 'default' => '' ],
				'instagram'    => [ 'label' => 'Instagram: ссылка (пусто — скрыть)', 'type' => 'url', 'default' => '' ],
				'map_url'      => [ 'label' => 'Карта: ссылка на виджет Яндекс.Карт или 2ГИС (src iframe)', 'type' => 'url', 'default' => 'https://yandex.ru/map-widget/v1/?um=constructor%3Ae2d659d56a7258f6d0e637cec68f3bddeb26c721ad57518961381b727abe893e&source=constructor' ],
				'route_url'    => [ 'label' => 'Ссылка «Построить маршрут»', 'type' => 'url', 'default' => 'https://yandex.kz/maps/?text=%D0%90%D0%BB%D0%BC%D0%B0%D1%82%D1%8B%2C%20%D1%83%D0%BB%D0%B8%D1%86%D0%B0%20%D0%91%D0%B0%D0%B9%D0%B7%D0%B0%D0%BA%D0%BE%D0%B2%D0%B0%2C%20125' ],
				'presentation' => [ 'label' => 'Ссылка на PDF-презентацию (пусто — скрыть)', 'type' => 'url', 'default' => '' ],
			],
		],
		'leads'    => [
			'title'  => 'Заявки и уведомления',
			'desc'   => 'Все заявки сохраняются в админке (раздел «Заявки»), а также отправляются на почту и, если заполнено, в Telegram.',
			'fields' => [
				'lead_email' => [ 'label' => 'Email для заявок (через запятую можно несколько)', 'default' => 'manager@big-a.kz' ],
				'tg_token'   => [ 'label' => 'Telegram: токен бота (от @BotFather)', 'default' => '' ],
				'tg_chat'    => [ 'label' => 'Telegram: chat_id получателя или группы', 'default' => '' ],
			],
		],
		'seo'      => [
			'title'  => 'SEO и подвал',
			'fields' => [
				'seo_title'   => [ 'label' => 'Title главной страницы', 'i18n' => true, 'default' => [
					'ru' => 'BIG-A — строительная компания в Алматы: проектирование, строительство и ремонт под ключ',
					'kz' => 'BIG-A — Алматыдағы құрылыс компаниясы: жобалау, құрылыс және жөндеу',
					'en' => 'BIG-A — construction company in Almaty: turnkey design, construction and renovation',
				] ],
				'seo_desc'    => [ 'label' => 'Description главной страницы', 'i18n' => true, 'type' => 'textarea', 'default' => [
					'ru' => 'Строительная компания BIG-A с 2007 года: проектирование, общестроительные и отделочные работы, инженерные сети, кровля, электромонтаж. 150+ реализованных проектов, фиксированная смета.',
					'kz' => 'BIG-A құрылыс компаниясы 2007 жылдан бері: жобалау, жалпы құрылыс және әрлеу жұмыстары, инженерлік желілер, шатыр, электр монтажы. 150+ жоба, белгіленген смета.',
					'en' => 'BIG-A construction company since 2007: design, general construction and finishing, engineering networks, roofing, electrical work. 150+ completed projects, fixed estimate.',
				] ],
				'footer_text' => [ 'label' => 'Текст в подвале', 'i18n' => true, 'type' => 'textarea', 'default' => [
					'ru' => 'Проектирование, строительство и ремонт коммерческих и частных объектов в Казахстане с 2007 года.',
					'kz' => '2007 жылдан бері Қазақстандағы коммерциялық және жеке нысандарды жобалау, салу және жөндеу.',
					'en' => 'Design, construction and renovation of commercial and private properties in Kazakhstan since 2007.',
				] ],
			],
		],
	];
	return $schema;
}

/** Описание поля по ключу. */
function biga_option_field( $key ) {
	static $flat = null;
	if ( null === $flat ) {
		$flat = [];
		foreach ( biga_options_schema() as $section ) {
			$flat += $section['fields'];
		}
	}
	return $flat[ $key ] ?? null;
}

/** Значение настройки на текущем (или указанном) языке. */
function biga_opt( $key, $lang = null ) {
	$field = biga_option_field( $key );
	if ( ! $field ) {
		return '';
	}
	if ( ! empty( $field['i18n'] ) ) {
		$lang    = $lang ?: biga_lang();
		$default = $field['default'][ $lang ] ?? $field['default']['ru'] ?? '';
		return biga_typo( biga_tokens( get_theme_mod( $key . '_' . $lang, $default ) ) );
	}
	return biga_tokens( get_theme_mod( $key, $field['default'] ?? '' ) );
}

/** Многострочная настройка → массив непустых строк. */
function biga_opt_lines( $key ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/u', (string) biga_opt( $key ) ) ) ) );
}

/** Строки вида «Заголовок | Текст» → [[title, text], …]. */
function biga_opt_pairs( $key ) {
	$out = [];
	foreach ( biga_opt_lines( $key ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$out[] = [ 'title' => $parts[0], 'text' => $parts[1] ?? '' ];
	}
	return $out;
}

/** Регистрация в Customizer. */
add_action( 'customize_register', function ( WP_Customize_Manager $wpc ) {
	$wpc->add_panel( 'biga', [ 'title' => 'Настройки сайта BIG-A', 'priority' => 20 ] );
	$langs  = biga_active_langs();
	$labels = biga_supported_langs();
	$prio   = 0;
	foreach ( biga_options_schema() as $sid => $section ) {
		$wpc->add_section( 'biga_' . $sid, [
			'title'       => $section['title'],
			'panel'       => 'biga',
			'description' => $section['desc'] ?? '',
		] );
		foreach ( $section['fields'] as $key => $field ) {
			$type = $field['type'] ?? 'text';
			$ids  = ! empty( $field['i18n'] )
				? array_map( function ( $l ) use ( $key, $field, $labels ) {
					return [ $key . '_' . $l, $field['label'] . ' · ' . $labels[ $l ]['short'], $field['default'][ $l ] ?? $field['default']['ru'] ?? '' ];
				}, $langs )
				: [ [ $key, $field['label'], $field['default'] ?? '' ] ];
			foreach ( $ids as list( $id, $label, $default ) ) {
				$sanitize = [
					'textarea' => 'sanitize_textarea_field',
					'url'      => 'esc_url_raw',
					'media'    => 'absint',
					'project'  => 'absint',
				][ $type ] ?? 'sanitize_text_field';
				$wpc->add_setting( $id, [ 'default' => $default, 'sanitize_callback' => $sanitize ] );
				$args = [ 'label' => $label, 'section' => 'biga_' . $sid, 'priority' => ++$prio ];
				if ( 'media' === $type ) {
					$wpc->add_control( new WP_Customize_Media_Control( $wpc, $id, $args + [ 'mime_type' => 'image' ] ) );
				} elseif ( 'project' === $type ) {
					$choices = [ 0 => '— автоматически —' ];
					foreach ( get_posts( [ 'post_type' => 'project', 'numberposts' => 200, 'lang' => 'ru' ] ) as $p ) {
						$choices[ $p->ID ] = $p->post_title;
					}
					$wpc->add_control( $id, $args + [ 'type' => 'select', 'choices' => $choices ] );
				} else {
					$wpc->add_control( $id, $args + [ 'type' => in_array( $type, [ 'textarea', 'url', 'email' ], true ) ? $type : 'text' ] );
				}
			}
		}
	}
} );
