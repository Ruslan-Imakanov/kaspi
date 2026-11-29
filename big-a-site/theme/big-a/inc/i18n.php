<?php
/**
 * Мультиязычность: текущий язык (Polylang, если активен) и словарь строк интерфейса RU / KZ / EN.
 * Без Polylang сайт работает только на русском — переключатель языков скрывается.
 *
 * @package big-a
 */

defined( 'ABSPATH' ) || exit;

/** Языки темы: слаг Polylang => [название, locale, короткая метка]. */
function biga_supported_langs() {
	return [
		'ru' => [ 'name' => 'Русский', 'locale' => 'ru_RU', 'short' => 'RU' ],
		'kz' => [ 'name' => 'Қазақша', 'locale' => 'kk', 'short' => 'KZ' ],
		'en' => [ 'name' => 'English', 'locale' => 'en_US', 'short' => 'EN' ],
	];
}

/** Слаг текущего языка: ru | kz | en. */
function biga_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		$slug = pll_current_language( 'slug' );
		if ( ! $slug && is_admin() && function_exists( 'pll_default_language' ) ) {
			$slug = pll_default_language( 'slug' );
		}
		if ( $slug && isset( biga_supported_langs()[ $slug ] ) ) {
			return $slug;
		}
	}
	return 'ru';
}

/** Активные языки сайта (слаги). */
function biga_active_langs() {
	if ( function_exists( 'pll_languages_list' ) ) {
		$list = array_values( array_intersect( (array) pll_languages_list( [ 'fields' => 'slug' ] ), array_keys( biga_supported_langs() ) ) );
		if ( $list ) {
			return $list;
		}
	}
	return [ 'ru' ];
}

/**
 * Экранная типографика: тире не переносится в начало строки,
 * короткие предлоги и союзы (RU) не остаются в конце строки.
 */
function biga_typo( $text ) {
	if ( ! is_string( $text ) || '' === $text ) {
		return $text;
	}
	$nbsp = "\u{00A0}";
	$text = str_replace( ' — ', $nbsp . '— ', $text );
	if ( 'ru' === biga_lang() ) {
		$text = preg_replace( '/(?<=^|[\s(«])(в|к|с|у|о|а|и|я|на|по|от|до|за|из|не|об|со|во|ко|для|без|при)\s/iu', '$1' . $nbsp, $text );
	}
	return $text;
}

/** Строка интерфейса на текущем языке. */
function biga_t( $key, $lang = null ) {
	static $dict = null;
	if ( null === $dict ) {
		$dict = biga_dictionary();
	}
	$lang = $lang ?: biga_lang();
	if ( ! isset( $dict[ $key ] ) ) {
		return $key;
	}
	$row = $dict[ $key ];
	$idx = [ 'ru' => 0, 'kz' => 1, 'en' => 2 ][ $lang ] ?? 0;
	return biga_typo( $row[ $idx ] ?? $row[0] );
}

/** Экранированный вывод строки интерфейса. */
function biga_e( $key ) {
	echo esc_html( biga_t( $key ) );
}

/** Склонение для русского: 1 год, 2 года, 5 лет. */
function biga_plural_ru( $n, $one, $few, $many ) {
	$n   = abs( (int) $n );
	$n10 = $n % 10;
	$n100 = $n % 100;
	if ( 1 === $n10 && 11 !== $n100 ) {
		return $one;
	}
	if ( $n10 >= 2 && $n10 <= 4 && ( $n100 < 10 || $n100 >= 20 ) ) {
		return $few;
	}
	return $many;
}

/** Сколько лет компании (обновляется автоматически каждый год). */
function biga_years() {
	return (int) wp_date( 'Y' ) - BIGA_FOUNDED;
}

/** Подстановка токенов {years} и {years_word} в настраиваемых текстах. */
function biga_tokens( $text ) {
	if ( false === strpos( (string) $text, '{' ) ) {
		return $text;
	}
	$years = biga_years();
	$word  = [
		'ru' => biga_plural_ru( $years, 'год', 'года', 'лет' ),
		'kz' => 'жыл',
		'en' => 1 === $years ? 'year' : 'years',
	][ biga_lang() ];
	return strtr( $text, [ '{years}' => $years, '{years_word}' => $word, '{founded}' => BIGA_FOUNDED ] );
}

/**
 * Словарь: ключ => [ru, kz, en].
 * Казахский перевод подготовлен для вычитки носителем языка перед запуском.
 */
function biga_dictionary() {
	return [
		// Навигация и кнопки
		'nav_home'          => [ 'Главная', 'Басты бет', 'Home' ],
		'nav_about'         => [ 'О компании', 'Компания туралы', 'About' ],
		'nav_services'      => [ 'Услуги', 'Қызметтер', 'Services' ],
		'nav_projects'      => [ 'Проекты', 'Жобалар', 'Projects' ],
		'nav_contacts'      => [ 'Контакты', 'Байланыс', 'Contacts' ],
		'nav_news'          => [ 'Новости', 'Жаңалықтар', 'News' ],
		'menu'              => [ 'Меню', 'Мәзір', 'Menu' ],
		'close'             => [ 'Закрыть', 'Жабу', 'Close' ],
		'language'          => [ 'Язык', 'Тіл', 'Language' ],
		'skip_link'         => [ 'Перейти к содержимому', 'Мазмұнға өту', 'Skip to content' ],
		'btn_lead'          => [ 'Оставить заявку', 'Өтінім қалдыру', 'Request a quote' ],
		'btn_callback'      => [ 'Заказать звонок', 'Кері қоңырау', 'Request a call' ],
		'btn_projects'      => [ 'Смотреть проекты', 'Жобаларды көру', 'View projects' ],
		'btn_all_projects'  => [ 'Все проекты', 'Барлық жобалар', 'All projects' ],
		'btn_all_services'  => [ 'Все услуги', 'Барлық қызметтер', 'All services' ],
		'btn_more'          => [ 'Подробнее', 'Толығырақ', 'Learn more' ],
		'btn_about'         => [ 'Подробнее о компании', 'Компания туралы толығырақ', 'More about us' ],
		'btn_discuss'       => [ 'Обсудить проект', 'Жобаны талқылау', 'Discuss a project' ],
		'btn_call'          => [ 'Позвонить', 'Қоңырау шалу', 'Call us' ],
		'btn_presentation'  => [ 'Скачать презентацию', 'Презентацияны жүктеу', 'Download presentation' ],
		'btn_home'          => [ 'На главную', 'Басты бетке', 'Back to home' ],
		'btn_back_projects' => [ 'Все проекты', 'Барлық жобалар', 'All projects' ],
		'btn_read'          => [ 'Читать', 'Оқу', 'Read' ],

		// Секции
		'eyebrow_portfolio' => [ 'Портфолио', 'Портфолио', 'Portfolio' ],
		'eyebrow_about'     => [ 'О компании', 'Компания туралы', 'About us' ],
		'eyebrow_services'  => [ 'Услуги', 'Қызметтер', 'Services' ],
		'eyebrow_why'       => [ 'Преимущества', 'Артықшылықтар', 'Why us' ],
		'eyebrow_process'   => [ 'Как мы работаем', 'Жұмыс тәртібі', 'How we work' ],
		'eyebrow_reviews'   => [ 'Отзывы', 'Пікірлер', 'Testimonials' ],
		'eyebrow_partners'  => [ 'Партнёры', 'Серіктестер', 'Partners' ],
		'eyebrow_contacts'  => [ 'Контакты', 'Байланыс', 'Contacts' ],
		'eyebrow_news'      => [ 'Новости', 'Жаңалықтар', 'News' ],
		'projects_title'    => [ 'Объекты, которые мы построили', 'Біз салған нысандар', 'Projects we have delivered' ],
		'projects_text'     => [ 'Магазины в торговых центрах, рестораны и кофейни, офисы, выставочные павильоны и частные дома по всему Казахстану.', 'Сауда орталықтарындағы дүкендер, мейрамханалар мен кофеханалар, кеңселер, көрме павильондары және Қазақстан бойынша жеке үйлер.', 'Shops in shopping malls, restaurants and coffee shops, offices, exhibition pavilions and private houses across Kazakhstan.' ],
		'services_title'    => [ 'Полный цикл работ — от проекта до сдачи объекта', 'Толық цикл — жобадан нысанды тапсыруға дейін', 'Full cycle — from design to handover' ],
		'services_text'     => [ 'Берём на себя проектирование, строительство, инженерные системы и отделку — вам не нужно искать отдельных подрядчиков.', 'Жобалау, құрылыс, инженерлік жүйелер мен әрлеуді өзімізге аламыз — бөлек мердігер іздеудің қажеті жоқ.', 'We handle design, construction, engineering systems and finishing — no need to look for separate contractors.' ],
		'why_title'         => [ 'Почему выбирают BIG-A', 'Неліктен BIG-A таңдайды', 'Why clients choose BIG-A' ],
		'process_title'     => [ 'Простой и прозрачный процесс', 'Қарапайым әрі ашық процесс', 'A simple and transparent process' ],
		'reviews_title'     => [ 'Нас рекомендуют', 'Бізді ұсынады', 'Recommended by our clients' ],
		'reviews_text'      => [ 'Благодарственные и рекомендательные письма от заказчиков.', 'Тапсырыс берушілердің алғыс және ұсыныс хаттары.', 'Letters of gratitude and recommendation from our clients.' ],
		'partners_title'    => [ 'С нами работают', 'Бізбен жұмыс істейді', 'Companies we work with' ],
		'contacts_title'    => [ 'Свяжитесь с нами', 'Бізбен байланысыңыз', 'Get in touch' ],
		'other_services'    => [ 'Другие услуги', 'Басқа қызметтер', 'Other services' ],
		'related_projects'  => [ 'Другие проекты', 'Басқа жобалар', 'More projects' ],
		'step'              => [ 'Этап', 'Кезең', 'Step' ],
		'service'           => [ 'Услуга', 'Қызмет', 'Service' ],

		// Проекты
		'filter_all'        => [ 'Все', 'Барлығы', 'All' ],
		'meta_category'     => [ 'Тип объекта', 'Нысан түрі', 'Type' ],
		'meta_city'         => [ 'Город', 'Қала', 'City' ],
		'meta_area'         => [ 'Площадь', 'Ауданы', 'Area' ],
		'meta_year'         => [ 'Год', 'Жыл', 'Year' ],
		'sqm'               => [ 'м²', 'м²', 'm²' ],
		'next_project'      => [ 'Следующий проект', 'Келесі жоба', 'Next project' ],
		'prev_project'      => [ 'Предыдущий проект', 'Алдыңғы жоба', 'Previous project' ],
		'photos'            => [ 'Фотографии объекта', 'Нысан суреттері', 'Project photos' ],
		'open_photo'        => [ 'Открыть фото', 'Суретті ашу', 'Open photo' ],
		'projects_count'    => [ 'проектов в портфолио', 'жоба портфолиода', 'projects in portfolio' ],
		'project_cta'       => [ 'Нужен похожий объект?', 'Осындай нысан керек пе?', 'Need a similar project?' ],
		'project_cta_text'  => [ 'Расскажите о задаче — рассчитаем сроки и стоимость.', 'Міндетіңізді айтыңыз — мерзімі мен құнын есептеп береміз.', 'Tell us about your project — we will estimate the timeline and cost.' ],

		// Форма
		'form_title'        => [ 'Оставьте заявку', 'Өтінім қалдырыңыз', 'Leave a request' ],
		'form_text'         => [ 'Перезвоним в течение рабочего дня, уточним задачу и рассчитаем стоимость.', 'Жұмыс күні ішінде қоңырау шалып, міндетті нақтылап, құнын есептейміз.', 'We will call you back within a business day, clarify the task and estimate the cost.' ],
		'callback_title'    => [ 'Заказать звонок', 'Кері қоңырау', 'Request a call' ],
		'callback_text'     => [ 'Оставьте номер — менеджер перезвонит и ответит на вопросы.', 'Нөміріңізді қалдырыңыз — менеджер қоңырау шалып, сұрақтарға жауап береді.', 'Leave your number and our manager will call you back.' ],
		'f_name'            => [ 'Ваше имя', 'Атыңыз', 'Your name' ],
		'f_phone'           => [ 'Телефон', 'Телефон', 'Phone' ],
		'f_message'         => [ 'Расскажите об объекте (необязательно)', 'Нысан туралы айтыңыз (міндетті емес)', 'Tell us about the project (optional)' ],
		'f_consent'         => [ 'Согласен на обработку персональных данных', 'Дербес деректерімді өңдеуге келісемін', 'I agree to the processing of my personal data' ],
		'f_submit'          => [ 'Отправить заявку', 'Өтінім жіберу', 'Send request' ],
		'f_sending'         => [ 'Отправляем…', 'Жіберілуде…', 'Sending…' ],
		'f_success'         => [ 'Спасибо! Заявка отправлена — мы свяжемся с вами в течение рабочего дня.', 'Рахмет! Өтінім жіберілді — жұмыс күні ішінде хабарласамыз.', 'Thank you! Your request has been sent — we will contact you within a business day.' ],
		'f_error'           => [ 'Не удалось отправить заявку. Попробуйте ещё раз или позвоните нам.', 'Өтінім жіберілмеді. Қайталап көріңіз немесе бізге қоңырау шалыңыз.', 'Could not send the request. Please try again or call us.' ],
		'f_err_name'        => [ 'Укажите имя', 'Атыңызды жазыңыз', 'Please enter your name' ],
		'f_err_phone'       => [ 'Укажите номер телефона полностью', 'Телефон нөмірін толық жазыңыз', 'Please enter a full phone number' ],
		'f_err_consent'     => [ 'Нужно согласие на обработку данных', 'Деректерді өңдеуге келісім қажет', 'Consent is required' ],
		'f_err_spam'        => [ 'Слишком много заявок. Попробуйте позже или позвоните нам.', 'Өтінім тым көп. Кейінірек көріңіз немесе қоңырау шалыңыз.', 'Too many requests. Please try later or call us.' ],

		// Контакты и подвал
		'c_address'         => [ 'Адрес', 'Мекенжай', 'Address' ],
		'c_phones'          => [ 'Телефоны', 'Телефондар', 'Phones' ],
		'c_email'           => [ 'Почта', 'Пошта', 'Email' ],
		'c_hours'           => [ 'Режим работы', 'Жұмыс уақыты', 'Working hours' ],
		'c_social'          => [ 'Мессенджеры и соцсети', 'Мессенджерлер мен әлеуметтік желілер', 'Messengers & social' ],
		'c_route'           => [ 'Построить маршрут', 'Бағыт құру', 'Get directions' ],
		'c_map'             => [ 'Показать карту', 'Картаны көрсету', 'Show map' ],
		'footer_nav'        => [ 'Навигация', 'Навигация', 'Navigation' ],
		'footer_services'   => [ 'Услуги', 'Қызметтер', 'Services' ],
		'footer_contacts'   => [ 'Контакты', 'Байланыс', 'Contacts' ],
		'rights'            => [ 'Все права защищены', 'Барлық құқықтар қорғалған', 'All rights reserved' ],
		'to_top'            => [ 'Наверх', 'Жоғары', 'Back to top' ],

		// Прочее
		'breadcrumbs'       => [ 'Навигационная цепочка', 'Навигациялық тізбек', 'Breadcrumbs' ],
		'not_found_title'   => [ 'Страница не найдена', 'Бет табылмады', 'Page not found' ],
		'not_found_text'    => [ 'Возможно, страница переехала после обновления сайта. Загляните в проекты или вернитесь на главную.', 'Сайт жаңартылғаннан кейін бет басқа жерге көшкен болуы мүмкін. Жобаларды қараңыз немесе басты бетке оралыңыз.', 'The page may have moved after the website update. Check out our projects or go back to the home page.' ],
		'nothing_found'     => [ 'Здесь пока ничего нет.', 'Әзірге ештеңе жоқ.', 'Nothing here yet.' ],
		'news_title'        => [ 'Новости компании', 'Компания жаңалықтары', 'Company news' ],
		'prev'              => [ 'Назад', 'Артқа', 'Previous' ],
		'next'              => [ 'Вперёд', 'Алға', 'Next' ],
		'scroll'            => [ 'Листайте', 'Төмен айналдырыңыз', 'Scroll' ],
	];
}
