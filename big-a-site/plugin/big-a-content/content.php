<?php
/**
 * Контент сайта BIG-A (тексты со старого сайта big-a.kz, отредактированные; переводы KZ/EN).
 * Казахские тексты нужно вычитать носителю языка перед запуском.
 *
 * Блоки текста: ['p' => '…'], ['h2' => '…'], ['ul' => ['…', '…']].
 *
 * @package big-a-content
 */

defined( 'ABSPATH' ) || exit;

$c = [
	'almaty'       => [ 'ru' => 'Алматы', 'kz' => 'Алматы', 'en' => 'Almaty' ],
	'astana'       => [ 'ru' => 'Астана', 'kz' => 'Астана', 'en' => 'Astana' ],
	'kyzylorda'    => [ 'ru' => 'Кызылорда', 'kz' => 'Қызылорда', 'en' => 'Kyzylorda' ],
	'aport'        => [ 'ru' => 'Алматы, ТРЦ «Апорт»', 'kz' => 'Алматы, «Апорт» сауда орталығы', 'en' => 'Almaty, Aport Mall' ],
	'megasilkway'  => [ 'ru' => 'Астана, ТРЦ Mega Silk Way', 'kz' => 'Астана, Mega Silk Way сауда орталығы', 'en' => 'Astana, Mega Silk Way Mall' ],
	'none'         => [ 'ru' => '', 'kz' => '', 'en' => '' ],
];

/** Короткий конструктор проекта. */
$project = function ( $slug, $cat, $titles, $city, $area = '', $year = '', $featured = false, $slugs = [] ) {
	return compact( 'slug', 'cat', 'titles', 'city', 'area', 'year', 'featured', 'slugs' );
};

return [
	'langs' => [
		'ru' => [ 'name' => 'Русский', 'locale' => 'ru_RU', 'flag' => 'ru', 'order' => 0 ],
		'kz' => [ 'name' => 'Қазақша', 'locale' => 'kk', 'flag' => 'kz', 'order' => 1 ],
		'en' => [ 'name' => 'English', 'locale' => 'en_US', 'flag' => 'us', 'order' => 2 ],
	],

	'cats' => [
		'retail'  => [ 'ru' => [ 'Магазины и шоурумы', 'magaziny' ], 'kz' => [ 'Дүкендер мен шоурумдар', 'dukender' ], 'en' => [ 'Retail & showrooms', 'retail' ] ],
		'food'    => [ 'ru' => [ 'Рестораны и кафе', 'restorany' ], 'kz' => [ 'Мейрамханалар мен кафелер', 'meiramkhanalar' ], 'en' => [ 'Restaurants & cafés', 'restaurants' ] ],
		'offices' => [ 'ru' => [ 'Офисы и банки', 'ofisy' ], 'kz' => [ 'Кеңселер мен банктер', 'kenseler' ], 'en' => [ 'Offices & banks', 'offices' ] ],
		'expo'    => [ 'ru' => [ 'Выставочные павильоны', 'vystavki' ], 'kz' => [ 'Көрме павильондары', 'kormeler' ], 'en' => [ 'Exhibition pavilions', 'exhibitions' ] ],
		'houses'  => [ 'ru' => [ 'Частные дома', 'doma' ], 'kz' => [ 'Жеке үйлер', 'uiler' ], 'en' => [ 'Private houses', 'houses' ] ],
	],

	'pages' => [
		'home'     => [
			'template' => '',
			'ru'       => [ 'title' => 'Главная', 'slug' => 'glavnaya' ],
			'kz'       => [ 'title' => 'Басты бет', 'slug' => 'basty-bet' ],
			'en'       => [ 'title' => 'Home', 'slug' => 'home' ],
		],
		'about'    => [
			'template' => 'about',
			'ru'       => [
				'title'   => 'О компании',
				'slug'    => 'o-kompanii',
				'excerpt' => 'Строительно-ремонтная компания полного цикла: проектирование, строительство, отделка и инженерные системы с 2007 года.',
				'blocks'  => [
					[ 'h2' => 'Наш подход' ],
					[ 'p' => 'Своевременно и качественно решать поставленные задачи нам помогают современные технические и технологические решения, а также сплочённый коллектив квалифицированных профессионалов, каждый из которых регулярно повышает квалификацию.' ],
					[ 'p' => 'Главные принципы нашей работы — индивидуальный подход к каждому проекту и каждому заказчику и использование только лучших строительных и отделочных материалов.' ],
					[ 'p' => 'Не бойтесь дать волю фантазии: все необходимые работы по проектированию, строительству, составлению и согласованию сметы мы берём на себя.' ],
				],
			],
			'kz'       => [
				'title'   => 'Компания туралы',
				'slug'    => 'kompaniya-turaly',
				'excerpt' => 'Толық циклді құрылыс-жөндеу компаниясы: 2007 жылдан бері жобалау, құрылыс, әрлеу және инженерлік жүйелер.',
				'blocks'  => [
					[ 'h2' => 'Біздің тәсіл' ],
					[ 'p' => 'Алға қойылған міндеттерді уақытында әрі сапалы шешуге заманауи техникалық және технологиялық шешімдер, сондай-ақ әрқайсысы біліктілігін үнемі арттырып отыратын білікті мамандардан құралған ауызбіршілігі мықты ұжым көмектеседі.' ],
					[ 'p' => 'Жұмысымыздың басты қағидаттары — әр жобаға және әр тапсырыс берушіге жеке көзқарас және тек ең үздік құрылыс және әрлеу материалдарын пайдалану.' ],
					[ 'p' => 'Қиялыңызға ерік беріңіз: жобалау, құрылыс, сметаны құру және келісу бойынша барлық қажетті жұмыстарды өзімізге аламыз.' ],
				],
			],
			'en'       => [
				'title'   => 'About us',
				'slug'    => 'about',
				'excerpt' => 'A full-cycle construction and renovation company: design, construction, finishing and engineering systems since 2007.',
				'blocks'  => [
					[ 'h2' => 'Our approach' ],
					[ 'p' => 'Modern technical solutions and a close-knit team of qualified professionals, each of whom regularly upgrades their skills, help us complete every task on time and to a high standard.' ],
					[ 'p' => 'The main principles of our work are an individual approach to every project and every client and the use of only the best construction and finishing materials.' ],
					[ 'p' => 'Feel free to let your imagination run wild: we take care of all design, construction, estimating and approval work.' ],
				],
			],
		],
		'services' => [
			'template' => 'services',
			'ru'       => [
				'title'  => 'Услуги',
				'slug'   => 'uslugi',
				'blocks' => [
					[ 'h2' => 'Наше оборудование' ],
					[ 'p' => 'Окрасочный аппарат Mark V компании Graco — признанного лидера в производстве окрасочного оборудования — рассчитан на высокую скорость потока, что позволяет закончить работу быстрее.' ],
					[ 'ul' => [
						'Система SmartControl™ 3.0 с манометром формирует равномерный окрасочный факел без перепадов давления — можно распылять более плотные покрытия через шланги большей длины',
						'ProGuard™ защищает от скачков напряжения',
						'ProConnect™ позволяет быстро заменить насос и ёмкость с материалом',
						'E-Control™ — регулятор давления на конце шланга',
						'Возможность подключения второго поста',
						'Высокое качество финишной окраски и меньший расход материала',
					] ],
				],
			],
			'kz'       => [
				'title'  => 'Қызметтер',
				'slug'   => 'qyzmetter',
				'blocks' => [
					[ 'h2' => 'Біздің жабдық' ],
					[ 'p' => 'Бояу жабдықтарын шығарудағы танылған көшбасшы Graco компаниясының Mark V бояу аппараты ағынның жоғары жылдамдығына есептелген — бұл жұмысты тезірек аяқтауға мүмкіндік береді.' ],
					[ 'ul' => [
						'Манометрі бар SmartControl™ 3.0 жүйесі қысымның ауытқуынсыз біркелкі бояу шоғырын қалыптастырады — тығызырақ жабындарды ұзынырақ шлангілер арқылы шашыратуға болады',
						'ProGuard™ кернеудің секірулерінен қорғайды',
						'ProConnect™ сорғы мен материал ыдысын жылдам ауыстыруға мүмкіндік береді',
						'E-Control™ — шлангінің ұшындағы қысым реттегіші',
						'Екінші постты қосу мүмкіндігі',
						'Жоғары сапалы әрлеу бояуы және материалды аз жұмсау',
					] ],
				],
			],
			'en'       => [
				'title'  => 'Services',
				'slug'   => 'services',
				'blocks' => [
					[ 'h2' => 'Our equipment' ],
					[ 'p' => 'The Mark V sprayer by Graco, a recognised leader in painting equipment, is designed for a high flow rate, so the job gets done faster.' ],
					[ 'ul' => [
						'SmartControl™ 3.0 with a pressure gauge creates an even spray fan without pressure drops, allowing thicker coatings through longer hoses',
						'ProGuard™ protects against voltage surges',
						'ProConnect™ allows quick replacement of the pump and material container',
						'E-Control™ pressure regulator at the end of the hose',
						'A second station can be connected',
						'High-quality finish and lower material consumption',
					] ],
				],
			],
		],
		'contacts' => [
			'template' => 'contacts',
			'ru'       => [ 'title' => 'Контакты', 'slug' => 'kontakty', 'excerpt' => 'Офис в Алматы. Позвоните, напишите или оставьте заявку — ответим в течение рабочего дня.' ],
			'kz'       => [ 'title' => 'Байланыс', 'slug' => 'bailanys', 'excerpt' => 'Алматыдағы кеңсе. Қоңырау шалыңыз, жазыңыз немесе өтінім қалдырыңыз — жұмыс күні ішінде жауап береміз.' ],
			'en'       => [ 'title' => 'Contacts', 'slug' => 'contacts', 'excerpt' => 'Our office is in Almaty. Call, email or leave a request — we will reply within a business day.' ],
		],
	],

	'services' => [
		[
			'key' => 'design', 'icon' => 'compass', 'image' => 'services/design.jpg',
			'ru'  => [ 'title' => 'Проектирование', 'slug' => 'proektirovanie', 'excerpt' => 'Пакет рабочей документации: стилевое решение, 3D-визуализация и полная техническая информация для строителей.', 'blocks' => [
				[ 'p' => 'Проект — это пакет рабочей документации, который включает не только стилевое решение и 3D-визуализацию помещения после ремонта, но и полную техническую информацию для бригады строителей.' ],
				[ 'ul' => [ 'Стилевое решение интерьера', '3D-визуализация помещения', 'Рабочая документация для строителей', 'Составление и согласование сметы' ] ],
				[ 'p' => 'Проектирование, строительство, составление и согласование сметы мы берём на себя — вам не нужно искать отдельных подрядчиков.' ],
			] ],
			'kz'  => [ 'title' => 'Жобалау', 'slug' => 'zhobalau', 'excerpt' => 'Жұмыс құжаттамасының пакеті: стильдік шешім, 3D-визуализация және құрылысшыларға арналған толық техникалық ақпарат.', 'blocks' => [
				[ 'p' => 'Жоба — бұл жөндеуден кейінгі үй-жайдың стильдік шешімі мен 3D-визуализациясын ғана емес, құрылысшылар бригадасына арналған толық техникалық ақпаратты да қамтитын жұмыс құжаттамасының пакеті.' ],
				[ 'ul' => [ 'Интерьердің стильдік шешімі', 'Үй-жайдың 3D-визуализациясы', 'Құрылысшыларға арналған жұмыс құжаттамасы', 'Сметаны құру және келісу' ] ],
				[ 'p' => 'Жобалауды, құрылысты, сметаны құру мен келісуді өзімізге аламыз — бөлек мердігер іздеудің қажеті жоқ.' ],
			] ],
			'en'  => [ 'title' => 'Design & engineering', 'slug' => 'design', 'excerpt' => 'A full set of working documents: design concept, 3D visualisation and complete technical information for the construction crew.', 'blocks' => [
				[ 'p' => 'A design project is a package of working documentation that includes not only the design concept and a 3D visualisation of the space after renovation, but also complete technical information for the construction crew.' ],
				[ 'ul' => [ 'Interior design concept', '3D visualisation of the space', 'Working drawings for the crew', 'Cost estimate preparation and approval' ] ],
				[ 'p' => 'We take care of design, construction, estimates and approvals — no need to look for separate contractors.' ],
			] ],
		],
		[
			'key' => 'general', 'icon' => 'building', 'image' => 'services/general.jpg',
			'ru'  => [ 'title' => 'Общестроительные работы', 'slug' => 'obshhestroitelnye-raboty', 'excerpt' => 'Фасады, земляные работы, фундаменты, возведение стен и реконструкция зданий.', 'blocks' => [
				[ 'p' => 'Выполняем полный спектр общестроительных работ — от подготовки участка до реконструкции действующих зданий.' ],
				[ 'ul' => [ 'Земляные работы', 'Устройство фундаментов', 'Возведение стен', 'Фасадные работы', 'Реконструкция зданий' ] ],
				[ 'p' => 'Все работы ведутся в соответствии со строительными стандартами и нормами, материалы и технологии имеют официальные сертификаты.' ],
			] ],
			'kz'  => [ 'title' => 'Жалпы құрылыс жұмыстары', 'slug' => 'zhalpy-qurylys', 'excerpt' => 'Қасбеттер, жер жұмыстары, іргетастар, қабырға тұрғызу және ғимараттарды қайта жаңарту.', 'blocks' => [
				[ 'p' => 'Учаскені дайындаудан бастап жұмыс істеп тұрған ғимараттарды қайта жаңартуға дейінгі жалпы құрылыс жұмыстарының толық кешенін орындаймыз.' ],
				[ 'ul' => [ 'Жер жұмыстары', 'Іргетас орнату', 'Қабырға тұрғызу', 'Қасбет жұмыстары', 'Ғимараттарды қайта жаңарту' ] ],
				[ 'p' => 'Барлық жұмыс құрылыс стандарттары мен нормаларына сәйкес жүргізіледі, материалдар мен технологиялардың ресми сертификаттары бар.' ],
			] ],
			'en'  => [ 'title' => 'General construction', 'slug' => 'general-construction', 'excerpt' => 'Facades, earthworks, foundations, wall construction and building reconstruction.', 'blocks' => [
				[ 'p' => 'We carry out the full range of general construction work — from site preparation to the reconstruction of existing buildings.' ],
				[ 'ul' => [ 'Earthworks', 'Foundations', 'Wall construction', 'Facade work', 'Building reconstruction' ] ],
				[ 'p' => 'All work complies with construction standards and regulations; our materials and technologies are officially certified.' ],
			] ],
		],
		[
			'key' => 'finishing', 'icon' => 'roller', 'image' => 'services/finishing.jpg',
			'ru'  => [ 'title' => 'Отделочные работы', 'slug' => 'otdelochnye-raboty', 'excerpt' => 'Внутренняя и наружная отделка класса эконом, бизнес и VIP: декоративные краски и штукатурки, фасады любой сложности.', 'blocks' => [
				[ 'p' => 'Выполняем внутреннюю и наружную отделку в любом классе — эконом, бизнес и VIP: эксклюзивную отделку с применением декоративных красок и штукатурок, отделку фасадов любого уровня сложности.' ],
				[ 'ul' => [ 'Жилые коттеджи', 'Офисные и производственные помещения', 'Рестораны и кафе', 'Магазины в торговых центрах' ] ],
				[ 'p' => 'Для покраски используем профессиональный окрасочный аппарат Graco Mark V — он ускоряет работу и даёт ровное финишное покрытие.' ],
			] ],
			'kz'  => [ 'title' => 'Әрлеу жұмыстары', 'slug' => 'arleu-zhumystary', 'excerpt' => 'Эконом, бизнес және VIP класындағы ішкі және сыртқы әрлеу: сәндік бояулар мен сылақтар, кез келген күрделіліктегі қасбеттер.', 'blocks' => [
				[ 'p' => 'Ішкі және сыртқы әрлеуді кез келген класта орындаймыз — эконом, бизнес және VIP: сәндік бояулар мен сылақтарды қолдана отырып эксклюзивті әрлеу, кез келген күрделіліктегі қасбеттерді әрлеу.' ],
				[ 'ul' => [ 'Жеке коттедждер', 'Кеңсе және өндірістік үй-жайлар', 'Мейрамханалар мен кафелер', 'Сауда орталықтарындағы дүкендер' ] ],
				[ 'p' => 'Бояу үшін Graco Mark V кәсіби бояу аппаратын қолданамыз — ол жұмысты жылдамдатып, біркелкі әрлеу қабатын береді.' ],
			] ],
			'en'  => [ 'title' => 'Interior & exterior finishing', 'slug' => 'finishing', 'excerpt' => 'Economy, business and VIP-class finishing: decorative paints and plasters, facades of any complexity.', 'blocks' => [
				[ 'p' => 'We carry out interior and exterior finishing in any class — economy, business and VIP: exclusive finishes with decorative paints and plasters and facade finishing of any complexity.' ],
				[ 'ul' => [ 'Private cottages', 'Offices and industrial premises', 'Restaurants and cafés', 'Shops in shopping malls' ] ],
				[ 'p' => 'For painting we use a professional Graco Mark V sprayer — it speeds up the work and gives an even finish.' ],
			] ],
		],
		[
			'key' => 'welding', 'icon' => 'weld', 'image' => 'services/welding.jpg',
			'ru'  => [ 'title' => 'Металлоконструкции и сварка', 'slug' => 'metallokonstrukcii-i-svarka', 'excerpt' => 'Сварка труб и конструкций из металла, алюминия и стали с соблюдением правил безопасности.', 'blocks' => [
				[ 'p' => 'Наши опытные сварщики качественно выполняют сварку труб и конструкций из металла, алюминия и стали. Мы чётко соблюдаем правила безопасности и используем современное сварочное оборудование, которое гарантирует качество шва на любом материале.' ],
				[ 'ul' => [ 'Металлоконструкции', 'Сварка труб', 'Работа с алюминием и сталью' ] ],
			] ],
			'kz'  => [ 'title' => 'Металл конструкциялар және дәнекерлеу', 'slug' => 'metall-konstrukciyalar', 'excerpt' => 'Металл, алюминий және болаттан жасалған құбырлар мен конструкцияларды қауіпсіздік ережелерін сақтай отырып дәнекерлеу.', 'blocks' => [
				[ 'p' => 'Тәжірибелі дәнекерлеушілеріміз металл, алюминий және болаттан жасалған құбырлар мен конструкцияларды сапалы дәнекерлейді. Қауіпсіздік ережелерін қатаң сақтаймыз және кез келген материалда сапалы жік беретін заманауи дәнекерлеу жабдығын қолданамыз.' ],
				[ 'ul' => [ 'Металл конструкциялар', 'Құбырларды дәнекерлеу', 'Алюминий және болатпен жұмыс' ] ],
			] ],
			'en'  => [ 'title' => 'Steel structures & welding', 'slug' => 'welding', 'excerpt' => 'Welding of pipes and structures made of metal, aluminium and steel in full compliance with safety rules.', 'blocks' => [
				[ 'p' => 'Our experienced welders carry out high-quality welding of pipes and structures made of metal, aluminium and steel. We strictly follow safety rules and use modern welding equipment that guarantees a quality weld on any material.' ],
				[ 'ul' => [ 'Steel structures', 'Pipe welding', 'Aluminium and steel work' ] ],
			] ],
		],
		[
			'key' => 'networks', 'icon' => 'pipes', 'image' => 'services/networks.jpg',
			'ru'  => [ 'title' => 'Инженерные сети', 'slug' => 'inzhenernye-seti', 'excerpt' => 'Внутренние и внешние сети: тепло, электричество, газ, водоснабжение и канализация.', 'blocks' => [
				[ 'p' => 'Инженерные сети — это комплекс оборудования и сооружений, который обеспечивает объект тепловыми, электрическими и газовыми коммуникациями, водоснабжением и водоотведением. Строим как внутренние, так и внешние сети.' ],
				[ 'ul' => [ 'Теплоснабжение', 'Электроснабжение', 'Газоснабжение', 'Водоснабжение', 'Канализация' ] ],
			] ],
			'kz'  => [ 'title' => 'Инженерлік желілер', 'slug' => 'inzhenerlik-zheliler', 'excerpt' => 'Ішкі және сыртқы желілер: жылу, электр, газ, сумен жабдықтау және кәріз.', 'blocks' => [
				[ 'p' => 'Инженерлік желілер — нысанды жылу, электр және газ коммуникацияларымен, сумен жабдықтау және су бұру жүйелерімен қамтамасыз ететін жабдықтар мен құрылыстар кешені. Ішкі және сыртқы желілерді саламыз.' ],
				[ 'ul' => [ 'Жылумен жабдықтау', 'Электрмен жабдықтау', 'Газбен жабдықтау', 'Сумен жабдықтау', 'Кәріз' ] ],
			] ],
			'en'  => [ 'title' => 'Utility networks', 'slug' => 'utilities', 'excerpt' => 'Internal and external networks: heating, power, gas, water supply and sewerage.', 'blocks' => [
				[ 'p' => 'Utility networks are a complex of equipment and structures that supply a building with heat, electricity, gas, water and drainage. We build both internal and external networks.' ],
				[ 'ul' => [ 'Heat supply', 'Power supply', 'Gas supply', 'Water supply', 'Sewerage' ] ],
			] ],
		],
		[
			'key' => 'security', 'icon' => 'shield', 'image' => 'services/security.jpg',
			'ru'  => [ 'title' => 'Системы безопасности', 'slug' => 'sistemy-bezopasnosti', 'excerpt' => 'Видеонаблюдение, охрана, контроль доступа и пожарная сигнализация в единой системе.', 'blocks' => [
				[ 'p' => 'Создаём централизованно управляемую систему, которая реагирует на нештатные ситуации и несанкционированное проникновение в здание и оповещает о них, разграничивает доступ сотрудников в помещения и сохраняет информацию о событиях для последующего просмотра.' ],
				[ 'ul' => [ 'Видеонаблюдение', 'Охранная сигнализация', 'Контроль доступа', 'Пожарная сигнализация' ] ],
			] ],
			'kz'  => [ 'title' => 'Қауіпсіздік жүйелері', 'slug' => 'qauipsizdik-zhuieleri', 'excerpt' => 'Бейнебақылау, күзет, қолжетімділікті бақылау және өрт дабылы — бір жүйеде.', 'blocks' => [
				[ 'p' => 'Төтенше жағдайлар мен ғимаратқа рұқсатсыз кіруге жауап беріп, ол туралы хабарлайтын, қызметкерлердің үй-жайларға кіруін шектейтін және оқиғалар туралы ақпаратты кейін қарау үшін сақтайтын орталықтан басқарылатын жүйе құрамыз.' ],
				[ 'ul' => [ 'Бейнебақылау', 'Күзет дабылы', 'Қолжетімділікті бақылау', 'Өрт дабылы' ] ],
			] ],
			'en'  => [ 'title' => 'Integrated security systems', 'slug' => 'security-systems', 'excerpt' => 'Video surveillance, intrusion alarm, access control and fire alarm in a single system.', 'blocks' => [
				[ 'p' => 'We build a centrally managed system that responds to emergencies and unauthorised entry and raises the alarm, controls staff access to premises and stores event records for later review.' ],
				[ 'ul' => [ 'Video surveillance', 'Intrusion alarm', 'Access control', 'Fire alarm' ] ],
			] ],
		],
		[
			'key' => 'electrical', 'icon' => 'bolt', 'image' => 'services/electrical.jpg',
			'ru'  => [ 'title' => 'Электромонтажные работы', 'slug' => 'elektromontazhnye-raboty', 'excerpt' => 'Электромонтаж, пусконаладка и сервис бытовых и производственных сетей любой сложности.', 'blocks' => [
				[ 'p' => 'Выполняем электромонтажные, пусконаладочные и сервисные работы на бытовых и производственных сетях любой сложности.' ],
				[ 'ul' => [ 'Электромонтаж', 'Пусконаладочные работы', 'Сервисное обслуживание' ] ],
			] ],
			'kz'  => [ 'title' => 'Электр монтаждау жұмыстары', 'slug' => 'elektr-montazhdau', 'excerpt' => 'Кез келген күрделіліктегі тұрмыстық және өндірістік желілерде электр монтаждау, іске қосу-баптау және сервис.', 'blocks' => [
				[ 'p' => 'Кез келген күрделіліктегі тұрмыстық және өндірістік желілерде электр монтаждау, іске қосу-баптау және сервистік жұмыстарды орындаймыз.' ],
				[ 'ul' => [ 'Электр монтаждау', 'Іске қосу-баптау жұмыстары', 'Сервистік қызмет көрсету' ] ],
			] ],
			'en'  => [ 'title' => 'Electrical work', 'slug' => 'electrical', 'excerpt' => 'Electrical installation, commissioning and maintenance of residential and industrial networks of any complexity.', 'blocks' => [
				[ 'p' => 'We carry out electrical installation, commissioning and maintenance work on residential and industrial networks of any complexity.' ],
				[ 'ul' => [ 'Electrical installation', 'Commissioning', 'Maintenance' ] ],
			] ],
		],
		[
			'key' => 'roofing', 'icon' => 'roof', 'image' => 'services/roofing.jpg',
			'ru'  => [ 'title' => 'Кровельные работы', 'slug' => 'krovelnye-raboty', 'excerpt' => 'Кровля из любых материалов и в любую погоду.', 'blocks' => [
				[ 'p' => 'Выполняем кровельные работы из любых материалов и в любую погоду.' ],
				[ 'p' => 'Как и на других этапах, работаем по фиксированной смете — стоимость не меняется без вашего согласия.' ],
			] ],
			'kz'  => [ 'title' => 'Шатыр жұмыстары', 'slug' => 'shatyr-zhumystary', 'excerpt' => 'Кез келген материалдан және кез келген ауа райында шатыр жұмыстары.', 'blocks' => [
				[ 'p' => 'Шатыр жұмыстарын кез келген материалдан және кез келген ауа райында орындаймыз.' ],
				[ 'p' => 'Басқа кезеңдердегідей, белгіленген смета бойынша жұмыс істейміз — құны сіздің келісіміңізсіз өзгермейді.' ],
			] ],
			'en'  => [ 'title' => 'Roofing', 'slug' => 'roofing', 'excerpt' => 'Roofing with any materials and in any weather.', 'blocks' => [
				[ 'p' => 'We carry out roofing work with any materials and in any weather.' ],
				[ 'p' => 'As at every other stage, we work to a fixed estimate — the price does not change without your consent.' ],
			] ],
		],
		[
			'key' => 'hvac', 'icon' => 'fan', 'image' => 'services/hvac.jpg',
			'ru'  => [ 'title' => 'Отопление, вентиляция и кондиционирование', 'slug' => 'otoplenie-ventilyaciya-kondicionirovanie', 'excerpt' => 'Монтаж систем отопления, вентиляции и кондиционирования в соответствии со всеми нормами.', 'blocks' => [
				[ 'p' => 'Монтируем системы отопления, вентиляции и кондиционирования в соответствии со всеми нормами — для офисов, магазинов, ресторанов и частных домов.' ],
				[ 'ul' => [ 'Отопление', 'Вентиляция', 'Кондиционирование' ] ],
			] ],
			'kz'  => [ 'title' => 'Жылыту, желдету және ауаны баптау', 'slug' => 'zhylytu-zheldetu', 'excerpt' => 'Барлық нормаларға сәйкес жылыту, желдету және ауаны баптау жүйелерін монтаждау.', 'blocks' => [
				[ 'p' => 'Кеңселер, дүкендер, мейрамханалар мен жеке үйлер үшін барлық нормаларға сәйкес жылыту, желдету және ауаны баптау жүйелерін монтаждаймыз.' ],
				[ 'ul' => [ 'Жылыту', 'Желдету', 'Ауаны баптау' ] ],
			] ],
			'en'  => [ 'title' => 'Heating, ventilation & air conditioning', 'slug' => 'hvac', 'excerpt' => 'Installation of heating, ventilation and air-conditioning systems in line with all regulations.', 'blocks' => [
				[ 'p' => 'We install heating, ventilation and air-conditioning systems in line with all regulations — for offices, shops, restaurants and private houses.' ],
				[ 'ul' => [ 'Heating', 'Ventilation', 'Air conditioning' ] ],
			] ],
		],
		[
			'key' => 'landscaping', 'icon' => 'leaf', 'image' => 'services/landscaping.jpg',
			'ru'  => [ 'title' => 'Благоустройство и озеленение', 'slug' => 'blagoustrojstvo-i-ozelenenie', 'excerpt' => 'Улучшаем внешний вид территории объекта: благоустройство и посадка растений.', 'blocks' => [
				[ 'p' => 'Благоустройство и озеленение — комплекс мероприятий, направленный на улучшение внешнего вида объекта с помощью посадки различных видов растений.' ],
			] ],
			'kz'  => [ 'title' => 'Абаттандыру және көгалдандыру', 'slug' => 'abattandyru', 'excerpt' => 'Нысан аумағының сыртқы көрінісін жақсартамыз: абаттандыру және өсімдік отырғызу.', 'blocks' => [
				[ 'p' => 'Абаттандыру және көгалдандыру — әртүрлі өсімдіктерді отырғызу арқылы нысанның сыртқы көрінісін жақсартуға бағытталған шаралар кешені.' ],
			] ],
			'en'  => [ 'title' => 'Landscaping', 'slug' => 'landscaping', 'excerpt' => 'We improve the look of the property grounds: landscaping and planting.', 'blocks' => [
				[ 'p' => 'Landscaping and greening is a set of measures to improve the appearance of a property by planting various kinds of plants.' ],
			] ],
		],
		[
			'key' => 'documents', 'icon' => 'document', 'image' => '',
			'ru'  => [ 'title' => 'Сопровождение документов', 'slug' => 'soprovozhdenie-dokumentov', 'excerpt' => 'Подготовка и согласование документации — от проекта и сметы до сдачи объекта.', 'blocks' => [
				[ 'p' => 'Берём на себя подготовку и согласование документации на всех этапах — от проекта и сметы до сдачи объекта в эксплуатацию.' ],
			] ],
			'kz'  => [ 'title' => 'Құжаттарды сүйемелдеу', 'slug' => 'quzhattardy-suiemeldeu', 'excerpt' => 'Құжаттаманы дайындау және келісу — жоба мен сметадан бастап нысанды тапсыруға дейін.', 'blocks' => [
				[ 'p' => 'Барлық кезеңдерде — жоба мен сметадан бастап нысанды пайдалануға бергенге дейін құжаттаманы дайындау мен келісуді өзімізге аламыз.' ],
			] ],
			'en'  => [ 'title' => 'Documentation support', 'slug' => 'documentation', 'excerpt' => 'Preparation and approval of documents — from design and estimate to handover.', 'blocks' => [
				[ 'p' => 'We prepare and approve documentation at every stage — from the design and estimate to the commissioning of the property.' ],
			] ],
		],
	],

	// Порядок = порядок в портфолио. Площадь — м², год — как на старом сайте.
	'projects' => [
		$project( 'hm', 'retail', [ 'Магазин H&M', 'H&M дүкені', 'H&M store' ], $c['none'], '3500', '2023', true ),
		$project( 'mon-amie', 'retail', [ 'Магазин Mon Amie', 'Mon Amie дүкені', 'Mon Amie store' ], $c['astana'], '', '2023' ),
		$project( 'abra', 'food', [ 'Ресторан Abra', 'Abra мейрамханасы', 'Abra restaurant' ], $c['almaty'], '', '2022', true ),
		$project( 'herbalife', 'offices', [ 'Офис Herbalife', 'Herbalife кеңсесі', 'Herbalife office' ], $c['almaty'], '', '2022', true ),
		$project( 'askona', 'retail', [ 'Магазин Askona', 'Askona дүкені', 'Askona store' ], $c['astana'], '', '2022', true ),
		$project( 'starbucks', 'food', [ 'Кофейня Starbucks', 'Starbucks кофеханасы', 'Starbucks coffee shop' ], $c['almaty'], '', '2019', true ),
		$project( 'expo-korea', 'expo', [ 'Павильон Республики Корея на EXPO-2017', 'EXPO-2017 көрмесіндегі Корея Республикасының павильоны', 'Republic of Korea pavilion at EXPO 2017' ], $c['astana'], '', '2017', true ),
		$project( 'hyundai', 'retail', [ 'Автосалон Hyundai', 'Hyundai автосалоны', 'Hyundai showroom' ], $c['megasilkway'], '170', '2017' ),
		$project( 'sberbank', 'offices', [ 'Отделение Сбербанка', 'Сбербанк бөлімшесі', 'Sberbank branch' ], $c['kyzylorda'], '2100', '2015' ),
		$project( 'park-bravo', 'retail', [ 'Магазин Park Bravo', 'Park Bravo дүкені', 'Park Bravo store' ], $c['aport'], '200', '2015' ),
		$project( 'choson', 'food', [ 'Ресторан Choson', 'Choson мейрамханасы', 'Choson restaurant' ], $c['aport'], '115', '2015' ),
		$project( 'mark-formelle', 'retail', [ 'Магазин Mark Formelle', 'Mark Formelle дүкені', 'Mark Formelle store' ], $c['aport'], '80', '2015' ),
		$project( 'ozyurt', 'food', [ 'Кафе Özyurt', 'Özyurt кафесі', 'Özyurt café' ], $c['aport'], '120', '2015' ),
		$project( 'jacobs', 'offices', [ 'Офис Jacobs', 'Jacobs кеңсесі', 'Jacobs office' ], $c['none'], '', '2015' ),
		$project( 'more-more', 'retail', [ 'Магазин more & more', 'more & more дүкені', 'more & more store' ], $c['aport'], '86', '2014' ),
		$project( 'greyder', 'retail', [ 'Магазин Greyder', 'Greyder дүкені', 'Greyder store' ], $c['aport'], '150', '2013', true ),
		$project( 'frato', 'retail', [ 'Салон мебели Frato', 'Frato жиһаз салоны', 'Frato furniture showroom' ], $c['aport'], '120', '2013' ),
		$project( 'filigrano', 'retail', [ 'Ювелирный салон Filigrano', 'Filigrano зергерлік салоны', 'Filigrano jewellery salon' ], $c['aport'], '80', '2013' ),
		$project( 'milavitsa', 'retail', [ 'Магазин Milavitsa', 'Milavitsa дүкені', 'Milavitsa store' ], $c['aport'], '57', '2013' ),
		$project( 'kind-burger', 'food', [ 'Кафе Kind Burger', 'Kind Burger кафесі', 'Kind Burger café' ], $c['aport'], '40', '2013' ),
		$project( 'dipndip', 'food', [ 'Шоколадное кафе Dipndip', 'Dipndip шоколад кафесі', 'Dipndip chocolate café' ], $c['megasilkway'], '137', '2013' ),
		$project( 'bags', 'retail', [ 'Магазин «1000 и 1 сумка»', '«1000 и 1 сумка» дүкені', '1000 & 1 Bags store' ], $c['aport'], '120', '2012', false, [ 'magazin-1000-i-1-sumka', '1000-i-1-sumka-dukeni', '1000-and-1-bags-store' ] ),
		$project( 'deloras', 'retail', [ 'Магазин Deloras', 'Deloras дүкені', 'Deloras store' ], $c['aport'], '102', '2012' ),
		$project( 'kigili', 'retail', [ 'Магазин Kiğılı', 'Kiğılı дүкені', 'Kiğılı store' ], $c['none'], '', '', false, [ 'magazin-kigili', 'kigili-dukeni', 'kigili-store' ] ),
		$project( 'mary-kay', 'offices', [ 'Офис Mary Kay', 'Mary Kay кеңсесі', 'Mary Kay office' ], $c['none'], '720', '' ),
		$project( 'korea-tourism', 'offices', [ 'Офис Korea Tourism Organization', 'Korea Tourism Organization кеңсесі', 'Korea Tourism Organization office' ], $c['none'], '140', '' ),
		$project( 'cottages', 'houses', [ 'Строительство коттеджей', 'Коттедждер құрылысы', 'Cottage construction' ], $c['none'], '', '' ),
	],

	'reviews'  => [
		[ 'key' => 'amk', 'title' => 'AMK Advertising', 'image' => 'letters/amk.jpg' ],
		[ 'key' => 'hyundai-1', 'title' => 'Hyundai Auto Kazakhstan', 'image' => 'letters/hyundai-1.jpg' ],
		[ 'key' => 'transavia', 'title' => 'Transavia', 'image' => 'letters/transavia.jpg' ],
		[ 'key' => 'hyundai-2', 'title' => 'Hyundai Auto Kazakhstan', 'image' => 'letters/hyundai-2.jpg' ],
		[ 'key' => 'white-wind', 'title' => 'Белый Ветер KZ', 'image' => 'letters/white-wind.jpg' ],
	],

	'partners' => [
		'siemens' => 'Siemens', 'knauf' => 'Knauf', 'legrand' => 'Legrand', 'sulpak' => 'Sulpak', 'technodom' => 'Technodom',
		'alina' => 'Alina Group', 'alinex' => 'AlinEX', 'kma' => 'KMA Security', 'euroelectric' => 'Euroelectric',
		'12-mesyacev' => '12 месяцев', 'elektrokompleks' => 'Электрокомплекс Азия', 'alprof' => 'Alprof',
		'altair' => 'Альтаир', 'vent-group' => 'Vent Group', 'mep-solutions' => 'MEP Solutions', 'bsi' => 'BSI Kazakhstan',
	],

	'site' => [
		'hero'         => 'site/hero.jpg',
		'cta'          => 'site/cta.jpg',
		'about'        => 'site/about.jpg',
		'presentation' => 'site/big-a-presentation-2017.pdf',
		'hero_project' => 'hm',
	],
];
