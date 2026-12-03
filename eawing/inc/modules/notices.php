<?php
/**
 * EA WING · คำเตือนเฉพาะจุดที่จำเป็น (เจ้าของสั่ง 3 ธ.ค. 2026: "ให้มีได้ แต่เฉพาะจุดที่จำเป็นจริง ๆ เท่านั้น")
 *
 * สวิตช์ `risk_minimal` (Customizer หมวด 40 · ค่าเริ่มต้น = เปิด) · ปิดสวิตช์ = คำเตือนกลับมาครบแบบเดิม ข้อความใน Customizer ไม่หาย
 *
 * ที่ยังอยู่เสมอ (จำเป็น):
 * - บรรทัดเตือนสั้นท้ายเว็บทุกหน้า (footer_risk_short) + หน้า /risk-disclosure/ ฉบับเต็ม
 * - ข้างตัวเลขผลทดสอบ: แถบเตือนใต้การ์ดข้อมูลของหน้าสินค้า หน้า Backtest และเงื่อนไขของผลทดสอบในเนื้อหา (เช่น 5 วันของ WING TWIN)
 * - จุดจ่ายเงิน: หมายเหตุใต้แพ็กเกจ (pricing_note) และเรื่องไม่มีการคืนเงิน
 * - คำบรรยาย "ภาพประกอบ ไม่ใช่ผลการเทรดจริง" ของภาพที่มีตัวเลข
 * - ข้อความความเสี่ยงที่เป็นเนื้อหา (หัวข้อความเสี่ยงในหน้าสินค้า ไม่มีการตัดขาดทุน ฯลฯ)
 *
 * ที่ซ่อน (ซ้ำกับท้ายเว็บ และอยู่ในหน้าที่ไม่มีตัวเลขผล):
 * - หน้าแรก: บรรทัดเตือนใต้ปุ่ม Hero · หมายเหตุใต้การ์ดสินค้า · ใต้ตารางเทียบ · ใต้การ์ดข้อมูลก่อนตัดสินใจ · ใต้แพ็กเกจ (margin note) · กล่องความเสี่ยงท้ายหน้า
 * - กล่อง "คำเตือนความเสี่ยง: / ข้อควรรู้ด้านความเสี่ยง: / ความเสี่ยงที่ควรรู้:" ท้ายเนื้อหาเพจและบทความ
 * - กล่องคำเตือนท้ายบทความ (risk_text) ใน single.php
 *
 * @package eawing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'eaw_defaults',
	static function ( $d ) {
		$d['risk_minimal'] = true;
		return $d;
	},
	30
);

add_filter(
	'eaw_customizer_sections',
	static function ( $sections ) {
		$sections['eaw_notices'] = array(
			'title'       => '40) คำเตือนเฉพาะจุดที่จำเป็น',
			'description' => 'ติ๊ก = ซ่อนคำเตือนที่ซ้ำกับบรรทัดท้ายเว็บ (หน้าแรก กล่องท้ายเพจและบทความ) เหลือเฉพาะท้ายเว็บ ข้างตัวเลขผลทดสอบ จุดจ่ายเงิน และหน้าความเสี่ยง · เอาติ๊กออก = แสดงครบแบบเดิม',
			'fields'      => array(
				'risk_minimal' => array( 'แสดงคำเตือนเฉพาะจุดที่จำเป็น', 'checkbox' ),
			),
		);
		return $sections;
	},
	41
);

/**
 * ใช้คำเตือนแบบน้อยอยู่หรือไม่
 */
function eaw_risk_minimal() {
	return (bool) eaw_mod( 'risk_minimal' );
}

/**
 * คีย์ของหน้าแรกที่ซ่อนตอนใช้คำเตือนแบบน้อย (ค่าใน Customizer ไม่ถูกลบ)
 */
function eaw_risk_minimal_keys() {
	return array(
		'hero_note'                => '',
		'home_products_note'       => '',
		'home_compare_note'        => '',
		'tests_note'               => '',
		'tests_pending_note'       => '',
		'home_pricing_margin_note' => '',
		'home_modes_note'          => '',
		'show_risk'                => false,
	);
}

add_action(
	'after_setup_theme',
	static function () {
		if ( ! eaw_risk_minimal() ) {
			return;
		}
		foreach ( eaw_risk_minimal_keys() as $key => $value ) {
			add_filter(
				'theme_mod_' . $key,
				static function () use ( $value ) {
					return $value;
				}
			);
		}
	},
	31
);

/**
 * กล่องคำเตือนท้ายเนื้อหาเพจและบทความ · หน้า /risk-disclosure/ คงไว้ทั้งหมด
 * (หลัง shortcode ที่ priority 11 · ก่อนสร้างสารบัญ)
 */
function eaw_risk_minimal_content( $content ) {
	if ( ! eaw_risk_minimal() || false === strpos( (string) $content, 'callout--warn' ) ) {
		return $content;
	}
	if ( function_exists( 'is_page' ) && is_page( 'risk-disclosure' ) ) {
		return $content;
	}
	$out = preg_replace(
		'#\s*<div class="callout callout--warn">\s*<p>\s*<strong>(?:คำเตือนความเสี่ยง|ข้อควรรู้ด้านความเสี่ยง|ความเสี่ยงที่ควรรู้):</strong>.*?</p>\s*</div>#su',
		'',
		(string) $content
	);
	return null === $out ? $content : $out;
}
add_filter( 'the_content', 'eaw_risk_minimal_content', 12 );
