<?php
/**
 * EA WING · ดีไซน์ Soft Sky (นิวมอฟิซึมแบบผสม · เจ้าของอนุมัติ 3 ธ.ค. 2026 "เอาแบบกรมท่า")
 *
 * สวิตช์ `softsky` (Customizer หมวด 41 · ค่าเริ่มต้น = เปิด) · เอาติ๊กออก = กลับเป็น Glass Sky ทันที ไม่ต้อง deploy
 * ตอนเปิด: <body> มีคลาส style-softsky และโหลด assets/css/softsky-skin.css ต่อท้าย CSS ทุกไฟล์
 * (ชื่อไฟล์ไม่ตรงกับชื่อโมดูล จึงไม่ถูกโหลดอัตโนมัติโดย eaw_assets())
 *
 * หลักของดีไซน์ (docs/design.md ส่วน Soft Sky · ต้นแบบ dev/mockup/neu/):
 * - พื้นสีเดียว #E7EDF5 ไม่มีกระจกเบลอ ไม่มีแสงสี · ส่วนต่าง ๆ เรียบ ไม่มีแผงครอบ
 * - การ์ดและปุ่มนูน (เงาคู่ สว่างบนซ้าย เข้มล่างขวา) · กดแล้ว/หน้าปัจจุบัน/FAQ ที่เปิด = กดลึก
 * - ปุ่มหลักกรมท่า · ปุ่มรองนูนสีพื้น · LINE เขียวเสมอ · เหลืองเหลือเป็นจุดเน้นเล็ก (เลขขั้น ป้ายแนะนำ)
 * - ตาราง กล่องข้อความ คำเตือน เรียบ ไม่นูน
 *
 * @package eawing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'eaw_defaults',
	static function ( $d ) {
		$d['softsky'] = true;
		return $d;
	},
	30
);

add_filter(
	'eaw_customizer_sections',
	static function ( $sections ) {
		$sections['eaw_softsky'] = array(
			'title'       => '41) ดีไซน์ Soft Sky',
			'description' => 'ติ๊ก = ใช้ดีไซน์ Soft Sky (การ์ดและปุ่มนูน ปุ่มหลักกรมท่า) · เอาติ๊กออก = กลับเป็นดีไซน์ Glass Sky แบบเดิม',
			'fields'      => array(
				'softsky' => array( 'ใช้ดีไซน์ Soft Sky', 'checkbox' ),
			),
		);
		return $sections;
	},
	42
);

/**
 * ใช้ดีไซน์ Soft Sky อยู่หรือไม่
 */
function eaw_softsky() {
	return (bool) eaw_mod( 'softsky' );
}

add_filter(
	'body_class',
	static function ( $classes ) {
		if ( eaw_softsky() ) {
			$classes[] = 'style-softsky';
		}
		return $classes;
	},
	20
);

/**
 * โหลดหลัง CSS ของทุกโมดูล (eaw_assets ลำดับ 10)
 */
function eaw_softsky_assets() {
	if ( ! eaw_softsky() ) {
		return;
	}
	$css = '/assets/css/softsky-skin.css';
	if ( ! file_exists( get_template_directory() . $css ) ) {
		return;
	}
	wp_enqueue_style( 'eaw-softsky', get_template_directory_uri() . $css, array( 'eaw-style' ), (string) filemtime( get_template_directory() . $css ) );
}
add_action( 'wp_enqueue_scripts', 'eaw_softsky_assets', 50 );
