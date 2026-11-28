<?php
/**
 * Langues : détection (Polylang si présent) et chaînes d'interface FR / AR.
 *
 * Les contenus (pages, examens, vidéos) sont traduits dans Polylang.
 * Les petites chaînes d'interface du thème sont ici, pour ne dépendre d'aucun fichier .mo.
 *
 * @package drelakkaoui
 */

defined( 'ABSPATH' ) || exit;

/** Langue courante : 'fr' ou 'ar'. */
function drk_lang(): string {
	if ( function_exists( 'pll_current_language' ) ) {
		$l = pll_current_language( 'slug' );
		if ( $l ) {
			return 'ar' === $l ? 'ar' : 'fr';
		}
	}
	return is_rtl() ? 'ar' : 'fr';
}

/** L'autre langue. */
function drk_other_lang(): string {
	return 'ar' === drk_lang() ? 'fr' : 'ar';
}

/** Chaîne d'interface traduite. */
function drk_t( string $key, ?string $lang = null ): string {
	static $s = array(
		'skip'             => array( 'fr' => 'Aller au contenu', 'ar' => 'الانتقال إلى المحتوى' ),
		'menu'             => array( 'fr' => 'Menu', 'ar' => 'القائمة' ),
		'nav_label'        => array( 'fr' => 'Navigation principale', 'ar' => 'القائمة الرئيسية' ),
		'call'             => array( 'fr' => 'Appeler le cabinet', 'ar' => 'اتصل بالعيادة' ),
		'call_short'       => array( 'fr' => 'Appeler', 'ar' => 'اتصال' ),
		'rdv'              => array( 'fr' => 'Rendez-vous', 'ar' => 'حجز موعد' ),
		'understand'       => array( 'fr' => 'Comprendre mon examen', 'ar' => 'تعرّف على فحصك' ),
		'other_version'    => array( 'fr' => 'Version française', 'ar' => 'تصفح الموقع بالعربية' ),
		'lang_name'        => array( 'fr' => 'Français', 'ar' => 'العربية' ),
		'hours'            => array( 'fr' => 'Horaires', 'ar' => 'أوقات العمل' ),
		'address'          => array( 'fr' => 'Adresse', 'ar' => 'العنوان' ),
		'booking'          => array( 'fr' => 'Rendez-vous', 'ar' => 'حجز موعد' ),
		'by_phone'         => array( 'fr' => 'Par téléphone au', 'ar' => 'بالهاتف على الرقم' ),
		'whatsapp'         => array( 'fr' => 'ou sur WhatsApp', 'ar' => 'أو عبر واتساب' ),
		'practical'        => array( 'fr' => 'Informations pratiques', 'ar' => 'معلومات عملية' ),
		'specialites'      => array( 'fr' => 'Les maladies prises en charge', 'ar' => 'الأمراض التي نعالجها' ),
		'examens'          => array( 'fr' => 'Examens et actes endoscopiques', 'ar' => 'الفحوصات والتدخلات بالمنظار' ),
		'examens_intro'    => array( 'fr' => 'Chaque fiche explique le déroulement de l’examen, sa préparation et ses suites.', 'ar' => 'تشرح كل بطاقة كيفية إجراء الفحص، والتحضير له، وما بعده.' ),
		'explorer'         => array( 'fr' => 'Explorer et diagnostiquer', 'ar' => 'الاستكشاف والتشخيص' ),
		'traiter'          => array( 'fr' => 'Traiter sans chirurgie', 'ar' => 'العلاج دون جراحة' ),
		'videos'           => array( 'fr' => 'Cas cliniques filmés en endoscopie', 'ar' => 'حالات سريرية مصوّرة بالمنظار' ),
		'all_videos'       => array( 'fr' => 'Voir toutes les vidéos', 'ar' => 'مشاهدة جميع الفيديوهات' ),
		'play'             => array( 'fr' => 'Lire la vidéo', 'ar' => 'تشغيل الفيديو' ),
		'docteur'          => array( 'fr' => 'Le Docteur', 'ar' => 'الطبيب' ),
		'rdv_title'        => array( 'fr' => 'Prendre rendez-vous', 'ar' => 'حجز موعد' ),
		'cabinet_title'    => array( 'fr' => 'Le cabinet', 'ar' => 'العيادة' ),
		'cabinet_intro'    => array( 'fr' => 'Centre Médical El Menzeh, avenue des FAR à Rabat. Accueil, consultation et échographie sur place.', 'ar' => 'المركز الطبي المنزه، شارع القوات المسلحة الملكية بالرباط. الاستقبال والفحص والفحص بالصدى في عين المكان.' ),
		'urgence'          => array( 'fr' => 'En cas d’urgence médicale, appelez le', 'ar' => 'في حالة طوارئ طبية، اتصل بالرقم' ),
		'map'              => array( 'fr' => 'Plan d’accès au cabinet', 'ar' => 'خريطة الوصول إلى العيادة' ),
		'home'             => array( 'fr' => 'Accueil', 'ar' => 'الرئيسية' ),
		'what_is'          => array( 'fr' => 'En quoi consiste l’examen ?', 'ar' => 'ما هو هذا الفحص؟' ),
		'detects'          => array( 'fr' => 'Ce qu’il permet de détecter', 'ar' => 'ما الذي يكشف عنه' ),
		'parcours'         => array( 'fr' => 'Votre parcours, étape par étape', 'ar' => 'مسارك خطوة بخطوة' ),
		'avant'            => array( 'fr' => 'Avant l’examen', 'ar' => 'قبل الفحص' ),
		'jour'             => array( 'fr' => 'Le jour de l’examen', 'ar' => 'يوم الفحص' ),
		'apres'            => array( 'fr' => 'Après l’examen', 'ar' => 'بعد الفحص' ),
		'anesthesie'       => array( 'fr' => 'Anesthésie', 'ar' => 'التخدير' ),
		'biopsies'         => array( 'fr' => 'Biopsies', 'ar' => 'الخزعات' ),
		'duree'            => array( 'fr' => 'Durée', 'ar' => 'المدة' ),
		'video_cas'        => array( 'fr' => 'Vidéo du cas clinique', 'ar' => 'فيديو الحالة السريرية' ),
		'lies'             => array( 'fr' => 'Examens liés', 'ar' => 'فحوصات ذات صلة' ),
		'question'         => array( 'fr' => 'Une question sur votre examen ?', 'ar' => 'هل لديك سؤال حول فحصك؟' ),
		'question_sub'     => array( 'fr' => 'Le cabinet vous répond du lundi au samedi.', 'ar' => 'تجيبكم العيادة من الاثنين إلى السبت.' ),
		'disclaimer'       => array( 'fr' => 'Ces informations sont générales et ne remplacent pas une consultation.', 'ar' => 'هذه المعلومات عامة ولا تغني عن الاستشارة الطبية.' ),
		'all_exams'        => array( 'fr' => 'Tous les examens', 'ar' => 'جميع الفحوصات' ),
		'not_found'        => array( 'fr' => 'Cette page n’existe pas ou a été déplacée.', 'ar' => 'هذه الصفحة غير موجودة أو تم نقلها.' ),
		'back_home'        => array( 'fr' => 'Revenir à l’accueil', 'ar' => 'العودة إلى الصفحة الرئيسية' ),
		'legal'            => array( 'fr' => 'Mentions légales', 'ar' => 'الإشعارات القانونية' ),
		'footer_line'      => array( 'fr' => 'Dr Amine El Akkaoui, gastro-entérologue à Rabat', 'ar' => 'الدكتور أمين العقاوي، أخصائي أمراض الجهاز الهضمي بالرباط' ),
		'logo_alt'         => array( 'fr' => 'Dr Amine El Akkaoui — Spécialiste des maladies de l’appareil digestif et du foie', 'ar' => 'الدكتور أمين العقاوي — اختصاصي في أمراض الجهاز الهضمي والكبد' ),
	);
	$lang = $lang ?? drk_lang();
	return $s[ $key ][ $lang ] ?? ( $s[ $key ]['fr'] ?? $key );
}

/** Echo échappé d'une chaîne d'interface. */
function drk_e( string $key, ?string $lang = null ): void {
	echo esc_html( drk_t( $key, $lang ) );
}
