<?php
/**
 * EA WING · Shortcodes สำหรับใช้ในเนื้อหาเพจ/บทความ
 *
 * [eawing_line pos="xxx"]ข้อความปุ่ม[/eawing_line]  ปุ่ม LINE (ลิงก์จาก Customizer)
 * [eawing_brand]                                   ชื่อแบรนด์
 * [eawing_broker] / [eawing_broker field="server"] ชื่อโบรกเกอร์ / ชื่อเซิร์ฟเวอร์ MT5 (ตั้งค่าใน Customizer)
 * [eawing_ea] / [eawing_ea field="name|version|bt_range"] ชื่อไฟล์ EA รุ่นปัจจุบัน (EA_WING_V26.11.ex5) / ชื่อไม่มีนามสกุล / เลขรุ่น / ช่วงวันที่ Backtest มาตรฐาน
 * [eawing_calc type="lot|drawdown"]                เครื่องคำนวณ (JS ใน main.js)
 * [eawing_figure name="license-flow" alt="" caption=""] แผนภาพในธีม (assets/img/illus · รายชื่อใน eaw_figure_registry())
 *
 * @package eawing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function eaw_sc_line( $atts, $content = '' ) {
	$atts = shortcode_atts( array( 'pos' => 'content' ), $atts, 'eawing_line' );
	$text = trim( wp_strip_all_tags( (string) $content ) );
	if ( '' === $text ) {
		$text = 'สอบถามทีมงานทาง LINE';
	}
	// ไม่มี LINE → ใช้หน้า /go/ แทน · ไม่มีทั้งคู่ = ไม่แสดงปุ่ม (ไม่ชี้ไปที่ '#')
	$target = eaw_contact_target();
	if ( '' === $target['url'] ) {
		return '';
	}
	if ( ! $target['is_line'] ) {
		$text = eaw_mod( 'contact_fallback_text' );
	}
	return '<span class="sc-line"><a class="btn btn-fire" href="' . esc_url( $target['url'] ) . '"' . ( $target['is_line'] ? ' target="_blank" rel="noopener"' : '' ) . ' data-line-pos="' . esc_attr( sanitize_key( $atts['pos'] ) ) . '">'
		. eaw_icon( $target['is_line'] ? 'line' : 'chat' ) . '<span>' . esc_html( $text ) . '</span>' . eaw_icon( 'arrow' ) . '</a></span>';
}
add_shortcode( 'eawing_line', 'eaw_sc_line' );

function eaw_sc_brand() {
	return esc_html( eaw_mod( 'hero_title' ) ? eaw_mod( 'hero_title' ) : 'EA WING' );
}
add_shortcode( 'eawing_brand', 'eaw_sc_brand' );

function eaw_sc_broker( $atts ) {
	$atts = shortcode_atts( array( 'field' => 'name' ), $atts, 'eawing_broker' );
	$key  = 'server' === $atts['field'] ? 'broker_server' : ( 'url' === $atts['field'] ? 'broker_signup_url' : 'broker_name' );
	$val  = eaw_mod( $key );
	if ( 'broker_signup_url' === $key ) {
		return $val ? '<a class="btn btn-dark" href="' . esc_url( $val ) . '" target="_blank" rel="noopener sponsored">' . esc_html( eaw_mod( 'broker_signup_text' ) ) . ' ' . eaw_icon( 'external', 'icon icon-sm' ) . '</a>' : '';
	}
	return esc_html( $val );
}
add_shortcode( 'eawing_broker', 'eaw_sc_broker' );

/**
 * รุ่นของไฟล์ EA ที่แจกอยู่ · ตั้งที่เดียว (Customizer หมวด 29: ea_version, ea_bt_from, ea_bt_to) แล้วทุกหน้าเปลี่ยนตาม
 * เนื้อหาเพจ/บทความใช้ [eawing_ea] · ข้อความคู่มือใน Customizer ใช้ {ea} {ea_file} {ea_version} {bt_range} (eaw_guide_tokens)
 */
function eaw_ea_version() {
	$v = preg_replace( '/[^0-9.]/', '', (string) eaw_mod( 'ea_version' ) );
	return '' !== $v ? $v : '26.11';
}

function eaw_ea_name() {
	return 'EA_WING_V' . eaw_ea_version();
}

function eaw_ea_bt_range() {
	return trim( (string) eaw_mod( 'ea_bt_from' ) ) . ' ถึง ' . trim( (string) eaw_mod( 'ea_bt_to' ) );
}

function eaw_sc_ea( $atts ) {
	$atts = shortcode_atts(
		array(
			'field'   => 'file',
			'product' => '',
		),
		$atts,
		'eawing_ea'
	);
	/* สินค้าอื่น (inc/modules/products.php) · [eawing_ea product="btc|twin" field="name|version|bt_range"] */
	if ( '' !== $atts['product'] && function_exists( 'eaw_product' ) ) {
		$item = eaw_product( sanitize_key( $atts['product'] ) );
		if ( ! $item ) {
			return '';
		}
		switch ( $atts['field'] ) {
			case 'name':
				return esc_html( $item['file'] );
			case 'version':
				return esc_html( $item['version'] );
			case 'bt_range':
				return esc_html( eaw_product_bt_range( $item ) );
		}
		return esc_html( $item['file'] . '.ex5' );
	}
	/* ซ่อน EA WING (eawhide.php): [eawing_ea] ในบทความชี้ไป WING TWIN (ทองคำ XAUUSD M1 เหมือนกัน · ช่วง Backtest มาตรฐานเดียวกัน) */
	if ( 'bt_range' !== $atts['field'] && function_exists( 'eaw_eawing_hidden' ) && eaw_eawing_hidden() && function_exists( 'eaw_product' ) && eaw_product( 'twin' ) ) {
		return eaw_sc_ea( array( 'field' => $atts['field'], 'product' => 'twin' ) );
	}
	switch ( $atts['field'] ) {
		case 'name':
			return esc_html( eaw_ea_name() );
		case 'version':
			return esc_html( eaw_ea_version() );
		case 'bt_range':
			return esc_html( eaw_ea_bt_range() );
	}
	return esc_html( eaw_ea_name() . '.ex5' );
}
add_shortcode( 'eawing_ea', 'eaw_sc_ea' );

/**
 * [eawing_fact name="risk|sizing"] ข้อความกลางของ EA WING จาก Customizer (fact_risk · fact_sizing ใน products.php)
 * บทความใช้แทนการพิมพ์รายละเอียดเฉพาะรุ่นเอง เปลี่ยนรุ่น EA จึงแก้ที่เดียว
 */
function eaw_sc_fact( $atts ) {
	$atts = shortcode_atts( array( 'name' => 'risk' ), $atts, 'eawing_fact' );
	$key  = 'fact_' . sanitize_key( $atts['name'] );
	if ( ! in_array( $key, array( 'fact_risk', 'fact_sizing' ), true ) ) {
		return '';
	}
	return esc_html( trim( (string) eaw_mod( $key ) ) );
}
add_shortcode( 'eawing_fact', 'eaw_sc_fact' );

/**
 * แผนภาพในเนื้อหา (สร้างด้วย dev/make-art.php) · ชื่อ => ไฟล์กว้าง, ไฟล์มือถือ, alt ตั้งต้น
 * เปลี่ยนภาพเมื่อไหร่ให้เปลี่ยนเลข v ในชื่อไฟล์ (Cloudflare แคชตาม URL)
 */
function eaw_figure_registry() {
	return (array) apply_filters(
		'eaw_figure_registry',
		array(
			'how-it-works' => array( 'eawing-how-it-works-v2.webp', 'eawing-how-it-works-mobile-v2.webp', 'แผนภาพ EA WING ทำงานอย่างไร 4 ขั้น จากกราฟ XAUUSD M1 ถึงการติดตามจากมือถือ' ),
			'license-flow' => array( 'eawing-license-flow-v2.webp', 'eawing-license-flow-mobile-v2.webp', 'แผนภาพขั้นตอนเปิดสิทธิ์ EA WING: ส่งเลขบัญชีทาง LINE ทีมงานเปิดสิทธิ์ใน 5 นาที การ์ดล็อกอินเป็นสีเขียว และทำงานต่อได้ 72 ชั่วโมงเมื่อเน็ตหลุด' ),
			'vps-flow'     => array( 'eawing-vps-flow-v2.webp', 'eawing-vps-flow-mobile-v2.webp', 'แผนภาพการใช้ Windows VPS รัน EA: เช่า VPS ลง MT5 และ EA ต่อจากคอมหรือมือถือ แล้วปิดเครื่องของคุณได้' ),
			'account-flow' => array( 'eawing-account-flow-v2.webp', 'eawing-account-flow-mobile-v2.webp', 'แผนภาพเปิดบัญชี MT5 สำหรับใช้ EA 4 ขั้น: สมัคร ยืนยันตัวตน สร้างบัญชีเทรด และส่งเลขบัญชีให้ทีมงาน' ),
			/* แผนภาพเสาหลักของ 8 กลุ่มบทความ (dev/preview/art-types.php · 8 ต.ค. 2026) */
			'ea-loop'          => array( 'eawing-ea-loop-v2.webp', 'eawing-ea-loop-mobile-v2.webp', 'แผนภาพ EA ทำงานอย่างไรใน MT5: ราคาใหม่เข้ามา EA ตรวจเงื่อนไข ส่งคำสั่งเมื่อครบเงื่อนไข และโบรกเกอร์รับคำสั่ง วนซ้ำทุกครั้งที่ราคาขยับ' ),
			'mt5-map'          => array( 'eawing-mt5-map-v2.webp', 'eawing-mt5-map-mobile-v2.webp', 'แผนที่หน้าจอ MT5 หกจุดที่คนใช้ EA ต้องรู้จัก: ปุ่ม Algo Trading, Market Watch, Navigator, กราฟ, Toolbox และ Strategy Tester พร้อมปุ่มลัด' ),
			'vps-path'         => array( 'eawing-vps-path-v2.webp', 'eawing-vps-path-mobile-v2.webp', 'แผนภาพ VPS สำหรับ EA สามช่วง: เลือก ตั้งค่า และดูแล พร้อมรายการที่ต้องทำในแต่ละช่วง' ),
			'gold-sessions'    => array( 'eawing-gold-sessions-v2.webp', 'eawing-gold-sessions-mobile-v2.webp', 'ไทม์ไลน์หนึ่งวันของทองคำ XAUUSD ตามเวลาไทยช่วงเวลามาตรฐานของสหรัฐฯ: พักรายวัน ช่วงเอเชีย ยุโรปเปิด ยุโรปและสหรัฐฯ ซ้อนกัน และช่วงสหรัฐฯ พร้อมเวลาข่าวสหรัฐฯ และ FOMC โดยประมาณ' ),
			'risk-layers'      => array( 'eawing-risk-layers-v2.webp', 'eawing-risk-layers-mobile-v2.webp', 'แผนภาพชั้นป้องกันความเสี่ยงของพอร์ต 6 ชั้น: ความเสี่ยงต่อออเดอร์ ขนาด Lot เพดานขาดทุนรายวัน Drawdown ที่รับได้ Margin Level และ Stop Out และเงินเย็น' ),
			'plan-cycle'       => array( 'eawing-plan-cycle-v2.webp', 'eawing-plan-cycle-mobile-v2.webp', 'แผนภาพวงจรแผนการเทรดของคนใช้ EA 6 ขั้น: ตั้งเป้าหมาย กำหนดความเสี่ยง ทดสอบ เริ่มบัญชีจริงขนาดเล็ก ติดตามผล และทบทวนปรับแผน' ),
			'monitor-rhythm'   => array( 'eawing-monitor-rhythm-v2.webp', 'eawing-monitor-rhythm-mobile-v2.webp', 'แผนภาพจังหวะติดตามผล EA รายวัน รายสัปดาห์ และรายเดือน พร้อมสิ่งที่ต้องเช็กในแต่ละรอบ' ),
			'broker-checklist' => array( 'eawing-broker-checklist-v2.webp', 'eawing-broker-checklist-mobile-v2.webp', 'เช็กลิสต์เลือกโบรกเกอร์สำหรับ EA 6 ข้อ: ใบอนุญาต รองรับ MT5 และ EA ต้นทุนการเทรด สเปกสัญลักษณ์ ฝากถอนเงิน และลองด้วยเงินน้อยก่อน' ),
			/* ภาพหน้าจอ MT5 (assets/img/install/) · ช่อง 4-5 = ขนาดจริง · ช่อง 6 = แสดงขนาดจริงกลางกรอบ (ภาพเล็ก) */
			'mt5-open-data-folder' => array( '../install/eawing-mt5-open-data-folder-v1.webp', '', 'เมนู File ของ MT5 ที่ชี้ไปที่ Open Data Folder', 620, 300, true ),
			'mt5-navigator'        => array( '../install/eawing-mt5-navigator-v4.webp', '', 'หน้าต่าง Navigator ของ MT5 หมวด Expert Advisors ที่มีไฟล์ EA WING', 210, 270, true ),
			/* ครอปจากแดชบอร์ดในคู่มือ PDF ของชุดส่งลูกค้า (การ์ดล็อกอิน = รุ่น 5.0 หน้าตาเหมือนเดิม · ภาพรวมและปุ่มโหมด = รุ่น 26.11 · ภาพฝังในไฟล์ PDF ไม่ได้แก้ไข) */
			'login-card-states'    => array( '../install/eawing-login-card-states-v2.webp', '', 'การ์ดล็อกอินบนแดชบอร์ด EA WING 4 แบบ: ล็อกอินสำเร็จ (เขียว) กำลังตรวจสิทธิ์และใช้แบบผ่อนผัน (เหลือง) และล็อกอินไม่ผ่าน (แดง)', 822, 368 ),
			'dashboard-overview'   => array( '../install/eawing-dashboard-overview-v4.webp', '', 'ภาพรวมแดชบอร์ด EA WING พร้อมหมายเลขกำกับ 15 จุด ฝั่งซ้ายเป็นสถานะ การ์ดล็อกอิน ยอดเงิน ข่าวแดง ปุ่มโหมด Lite ปุ่มเดียว และปุ่มหยุดเปิดไม้ใหม่ ฝั่งขวาเป็นเป้ากำไรวันนี้ ทุนคิดไม้ ไม้ต่อตะกร้า ข่าวแดงและเวลาเทรด และข้อมูลตะกร้า', 1400, 980 ),
			'modes-version'        => array( '../install/eawing-mode-version-v4.webp', '', 'ปุ่มโหมดบนแดชบอร์ด EA WING มีปุ่มเดียวคือ Lite ใต้ปุ่มเขียนว่า Lite บินต่ำ เงิน 1 เท่าของทุนคิดไม้ โหมดเดียว และแถบท้ายแผงที่บอกเวอร์ชันของ EA กับ Magic 876001', 820, 223 ),
		)
	);
}

function eaw_sc_figure( $atts ) {
	$atts = shortcode_atts(
		array(
			'name'    => '',
			'alt'     => '',
			'caption' => '',
		),
		$atts,
		'eawing_figure'
	);
	$all  = eaw_figure_registry();
	$name = sanitize_key( $atts['name'] );
	if ( ! isset( $all[ $name ] ) ) {
		return '';
	}
	$fig  = $all[ $name ];
	$base = get_template_directory_uri() . '/assets/img/illus/';
	$alt  = '' !== trim( (string) $atts['alt'] ) ? $atts['alt'] : $fig[2];
	$w    = isset( $fig[3] ) ? (int) $fig[3] : 1600;
	$h    = isset( $fig[4] ) ? (int) $fig[4] : 760;
	$html = '<figure class="eaw-figure' . ( ! empty( $fig[5] ) ? ' eaw-figure--fit' : '' ) . ( ! empty( $fig[6] ) ? ' eaw-figure--scroll' : '' ) . '"><picture>';
	if ( ! empty( $fig[1] ) ) {
		$html .= '<source media="(max-width: 680px)" srcset="' . esc_url( $base . $fig[1] ) . '" width="800" height="1140">';
	}
	$html .= '<img src="' . esc_url( $base . $fig[0] ) . '" alt="' . esc_attr( $alt ) . '" width="' . $w . '" height="' . $h . '" loading="lazy" decoding="async"></picture>';
	if ( '' !== trim( (string) $atts['caption'] ) ) {
		$html .= '<figcaption>' . esc_html( $atts['caption'] ) . '</figcaption>';
	}
	return $html . '</figure>';
}
add_shortcode( 'eawing_figure', 'eaw_sc_figure' );

function eaw_sc_calc( $atts ) {
	$atts = shortcode_atts( array( 'type' => 'lot' ), $atts, 'eawing_calc' );
	static $n = 0;
	$n++;
	$id = 'calc-' . $n;

	ob_start();
	if ( 'drawdown' === $atts['type'] ) :
		?>
		<div class="calc" data-calc="drawdown" id="<?php echo esc_attr( $id ); ?>">
			<div class="calc-head">
				<?php echo eaw_icon_badge( 'chart' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<div>
					<strong>เครื่องคำนวณการฟื้นตัวจาก Drawdown</strong>
					<small>ใส่เปอร์เซ็นต์ที่พอร์ตลดลง แล้วดูว่าต้องเติบโตกลับอีกเท่าไรจึงกลับมาที่ทุนเดิม</small>
				</div>
			</div>
			<div class="calc-grid">
				<label class="calc-field">
					<span>พอร์ตลดลง (Drawdown %)</span>
					<input type="number" inputmode="decimal" min="0" max="99" step="0.1" value="20" data-in="dd">
				</label>
				<label class="calc-field">
					<span>ทุนตั้งต้น (USD) · ใส่หรือไม่ก็ได้</span>
					<input type="number" inputmode="decimal" min="0" step="1" value="1000" data-in="balance">
				</label>
			</div>
			<div class="calc-out" aria-live="polite">
				<div><span>ต้องเติบโตกลับ</span><strong data-out="gain">-</strong></div>
				<div><span>ทุนหลังลดลง</span><strong data-out="left">-</strong></div>
			</div>
			<div class="calc-bar" aria-hidden="true"><i data-out="bar"></i></div>
			<p class="calc-note">สูตรที่ใช้: ส่วนที่ต้องเติบโตกลับ = DD ÷ (1 - DD) · เป็นคณิตศาสตร์ล้วน ไม่ใช่ผลการเทรดของระบบใด</p>
		</div>
		<?php
	else :
		?>
		<div class="calc" data-calc="lot" id="<?php echo esc_attr( $id ); ?>">
			<div class="calc-head">
				<?php echo eaw_icon_badge( 'calc' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<div>
					<strong>เครื่องคำนวณ Lot ตามเงินที่ยอมเสีย</strong>
					<small>เริ่มจากทุน เปอร์เซ็นต์ที่ยอมเสียต่อออเดอร์ และระยะ Stop Loss แล้วได้ขนาด Lot ที่สอดคล้อง</small>
				</div>
			</div>
			<div class="calc-grid">
				<label class="calc-field">
					<span>ทุนในบัญชี (USD)</span>
					<input type="number" inputmode="decimal" min="0" step="1" value="1000" data-in="balance">
				</label>
				<label class="calc-field">
					<span>ยอมเสียต่อออเดอร์ (%)</span>
					<input type="number" inputmode="decimal" min="0" max="100" step="0.1" value="1" data-in="risk">
				</label>
				<label class="calc-field">
					<span>ระยะ Stop Loss (pips)</span>
					<input type="number" inputmode="decimal" min="0" step="0.1" value="50" data-in="sl">
				</label>
				<label class="calc-field">
					<span>ตัวอย่างสินทรัพย์</span>
					<select data-in="preset">
						<option value="10">คู่เงินที่ USD เป็นสกุลหลัง เช่น EURUSD · บัญชี USD</option>
						<option value="10">ทองคำ XAUUSD สัญญา 100 oz (นับ 1 pip = 0.10)</option>
						<option value="custom">ใส่มูลค่า pip เอง</option>
					</select>
				</label>
				<label class="calc-field">
					<span>มูลค่า 1 pip ที่ 1 lot (USD)</span>
					<input type="number" inputmode="decimal" min="0" step="0.01" value="10" data-in="pipval">
				</label>
				<label class="calc-field">
					<span>ขั้นของ Lot (เช่น 0.01)</span>
					<input type="number" inputmode="decimal" min="0.001" step="0.01" value="0.01" data-in="step">
				</label>
			</div>
			<div class="calc-out" aria-live="polite">
				<div><span>เงินที่ยอมเสียต่อออเดอร์</span><strong data-out="money">-</strong></div>
				<div><span>ขนาด Lot ที่ได้</span><strong data-out="lot">-</strong></div>
			</div>
			<p class="calc-note">ตัวเลขนี้เป็นค่าประมาณ มูลค่า pip จริงขึ้นกับสินทรัพย์ โบรกเกอร์ และสกุลเงินของบัญชี · ดูค่าจริงใน MT5 ได้ที่ Market Watch: คลิกขวาที่สินทรัพย์ แล้วเลือก Specification</p>
		</div>
		<?php
	endif;
	return ob_get_clean();
}
add_shortcode( 'eawing_calc', 'eaw_sc_calc' );
