<?php
/**
 * Template Name: Cronometraje de carreras
 *
 * @package Vlac_Systems
 */

get_header();

$img     = get_template_directory_uri() . '/assets/img';
$img_dir = get_template_directory() . '/assets/img/';

$cro_src = function ( $file, $opt_key ) use ( $img, $img_dir ) {
	$url = $opt_key ? vlac_opt( $opt_key ) : '';
	if ( $url ) {
		return $url;
	}
	return file_exists( $img_dir . $file ) ? $img . '/' . $file : '';
};

$cro_shot = function ( $file, $caption, $opt_key ) use ( $cro_src ) {
	$src = $cro_src( $file, $opt_key );
	echo '<figure class="cro-shot"><div class="cro-frame"><div class="bar"><i></i><i></i><i></i></div>';
	if ( $src ) {
		printf( '<img src="%s" alt="%s" loading="lazy" />', esc_url( $src ), esc_attr( $caption ) );
	} else {
		printf( '<div class="cro-shot-ph">Elige la imagen en <b>Personalizar → Página Cronometraje</b><br>o sube <code>assets/img/%s</code></div>', esc_html( $file ) );
	}
	echo '</div>';
	if ( $caption ) {
		printf( '<figcaption>%s</figcaption>', esc_html( $caption ) );
	}
	echo '</figure>';
};

$cro_phone = function ( $file, $caption, $opt_key ) use ( $cro_src ) {
	$src = $cro_src( $file, $opt_key );
	echo '<figure class="cro-phone">';
	if ( $src ) {
		printf( '<div class="cro-phone-body"><img src="%s" alt="%s" loading="lazy" /></div>', esc_url( $src ), esc_attr( $caption ) );
	} else {
		printf( '<div class="cro-phone-body"><div class="cro-dev-ph"><span>Imagen</span><code>%s</code></div></div>', esc_html( $file ) );
	}
	if ( $caption ) {
		printf( '<figcaption>%s</figcaption>', esc_html( $caption ) );
	}
	echo '</figure>';
};

$cro_dev = function ( $file, $ratio, $opt_key ) use ( $cro_src ) {
	$src = $cro_src( $file, $opt_key );
	if ( $src ) {
		printf( '<img class="shot" src="%s" alt="" loading="lazy" />', esc_url( $src ) );
	} else {
		printf( '<div class="cro-dev-ph" style="aspect-ratio:%s;"><span>Imagen</span><code>%s</code></div>', esc_attr( $ratio ), esc_html( $file ) );
	}
};

$check = '<svg viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<style>
	#cro-page{--cro-green:#2e9e5b;--cro-orange:#ff5a1f;}
	#cro-page .cro-hero{position:relative;overflow:hidden;}
	#cro-page .cro-hero::before{content:"";position:absolute;inset:0;z-index:0;background:radial-gradient(700px 380px at 82% 8%,rgba(193,39,45,.07),transparent 60%),linear-gradient(180deg,#fff,var(--bg-alt));}
	#cro-page .cro-hero .hero-grid{position:relative;z-index:1;display:grid;grid-template-columns:1.02fr 1.15fr;gap:50px;align-items:center;padding:66px 0 88px;}
	#cro-page .cro-hero h1{font-size:clamp(32px,4.4vw,50px);font-weight:800;}
	#cro-page .cro-hero .lead{color:var(--muted);font-size:18px;margin:20px 0 8px;max-width:520px;}
	#cro-page .cro-hero .hero-cta{display:flex;gap:14px;flex-wrap:wrap;margin-top:28px;}
	#cro-page .cro-hero .hero-note{display:flex;align-items:center;gap:8px;font-size:13.5px;color:var(--muted);margin-top:22px;}
	#cro-page .cro-hero .hero-note svg{width:16px;height:16px;color:var(--cro-green);}

	#cro-page .cro-dev-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;background:#eef0f3;color:var(--muted);text-align:center;padding:12px;font-size:11px;}
	#cro-page .cro-dev-ph code{font-size:9.5px;color:var(--red-dark);background:var(--red-soft);padding:2px 6px;border-radius:5px;word-break:break-all;}
	#cro-page .cro-montage .screen .cro-dev-ph{aspect-ratio:16/10;font-size:13px;}

	#cro-page .cro-frame{background:#fff;border:1px solid #d9d9de;border-radius:14px;overflow:hidden;box-shadow:var(--shadow-lg);}
	#cro-page .cro-frame .bar{display:flex;align-items:center;gap:6px;padding:9px 12px;background:#f3f3f5;border-bottom:1px solid #e6e6ea;}
	#cro-page .cro-frame .bar i{width:10px;height:10px;border-radius:50%;background:#d6d6dc;display:block;}
	#cro-page .cro-frame img{width:100%;height:auto;display:block;}

	#cro-page .cro-steps{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;}
	#cro-page .cro-step{position:relative;background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:28px 22px;transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease;}
	#cro-page .cro-step:hover{transform:translateY(-4px);box-shadow:var(--shadow-md);border-color:#e0d0d0;}
	#cro-page .cro-step .cro-num{position:absolute;top:20px;right:22px;font-family:'Manrope';font-weight:800;font-size:34px;color:var(--line-soft);line-height:1;}
	#cro-page .cro-ic{width:52px;height:52px;border-radius:13px;background:var(--red-soft);display:grid;place-items:center;margin-bottom:18px;}
	#cro-page .cro-ic svg{width:26px;height:26px;color:var(--red);}
	#cro-page .cro-step h3{font-size:17px;font-weight:700;margin-bottom:8px;}
	#cro-page .cro-step p{color:var(--muted);font-size:14.5px;}

	#cro-page .cro-rows{display:flex;flex-direction:column;gap:64px;}
	#cro-page .cro-row{display:grid;grid-template-columns:1fr 1.15fr;gap:46px;align-items:center;}
	#cro-page .cro-row.reverse .cro-row-text{order:2;}
	#cro-page .cro-row.reverse .cro-row-media{order:1;}
	#cro-page .cro-row-text h3{font-size:clamp(20px,2.4vw,26px);font-weight:800;}
	#cro-page .cro-row-text p{color:var(--muted);font-size:16.5px;margin-top:14px;max-width:440px;}
	#cro-page .cro-row-text ul{list-style:none;margin-top:18px;display:flex;flex-direction:column;gap:9px;}
	#cro-page .cro-row-text li{display:flex;align-items:flex-start;gap:9px;color:var(--ink);font-size:14.5px;}
	#cro-page .cro-row-text li svg{width:16px;height:16px;color:var(--red);flex:none;margin-top:3px;}

	#cro-page .cro-shots{display:grid;grid-template-columns:repeat(2,1fr);gap:26px;}
	#cro-page .cro-shot{margin:0;}
	#cro-page .cro-shot figcaption,#cro-page .cro-phone figcaption{margin-top:14px;font-family:'Manrope';font-weight:600;font-size:15px;color:var(--ink-strong);text-align:center;}
	#cro-page .cro-shot-ph{padding:52px 20px;text-align:center;color:var(--muted);font-size:14px;background:var(--bg-alt);}
	#cro-page .cro-shot-ph code{display:inline-block;margin-top:8px;font-size:13px;color:var(--red-dark);background:var(--red-soft);padding:4px 10px;border-radius:6px;}

	#cro-page .cro-phones{display:flex;justify-content:center;gap:30px;flex-wrap:wrap;}
	#cro-page .cro-phone{margin:0;width:240px;}
	#cro-page .cro-phone-body{background:#15171a;border-radius:34px;padding:10px;box-shadow:var(--shadow-lg);}
	#cro-page .cro-phone-body img{width:100%;height:auto;display:block;border-radius:25px;}
	#cro-page .cro-phone-body .cro-dev-ph{aspect-ratio:9/19.5;border-radius:25px;}

	#cro-page .cro-dark{background:#0e1014;color:#e9eaee;}
	#cro-page .cro-dark .sec-head h2{color:#fff;}
	#cro-page .cro-dark .sec-head p,#cro-page .cro-dark .cro-row-text p{color:#a5a8b1;}
	#cro-page .cro-dark .sec-kicker{color:var(--cro-orange);}
	#cro-page .cro-dark .cro-row-text h3{color:#fff;}
	#cro-page .cro-dark .cro-row-text li{color:#d5d7dd;}
	#cro-page .cro-dark .cro-row-text li svg{color:var(--cro-orange);}
	#cro-page .cro-dark .cro-frame{border-color:#2a2d35;}
	#cro-page .cro-dark .cro-frame .bar{background:#1a1d24;border-bottom-color:#2a2d35;}
	#cro-page .cro-dark .cro-frame .bar i{background:#3a3e48;}
	#cro-page .cro-dark .cro-phone figcaption{color:#e9eaee;}

	#cro-page .cro-mini{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;}
	#cro-page .cro-minic{background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:26px 22px;}
	#cro-page .cro-minic .cro-ic{width:44px;height:44px;border-radius:11px;margin-bottom:14px;}
	#cro-page .cro-minic .cro-ic svg{width:22px;height:22px;}
	#cro-page .cro-minic h3{font-size:16px;font-weight:700;margin-bottom:7px;}
	#cro-page .cro-minic p{color:var(--muted);font-size:14px;}

	@media (max-width:1000px){
		#cro-page .cro-steps{grid-template-columns:repeat(2,1fr);}
	}
	@media (max-width:900px){
		#cro-page .cro-hero .hero-grid{grid-template-columns:1fr;gap:34px;padding:52px 0 56px;}
		#cro-page .cro-shots,#cro-page .cro-mini{grid-template-columns:1fr;}
		#cro-page .cro-row{grid-template-columns:1fr;gap:22px;}
		#cro-page .cro-row.reverse .cro-row-text,#cro-page .cro-row.reverse .cro-row-media{order:0;}
	}
	@media (max-width:560px){
		#cro-page .cro-steps{grid-template-columns:1fr;}
		#cro-page .cro-phone{width:200px;}
	}
</style>

<div id="cro-page">

	<section class="cro-hero">
		<div class="wrap">
			<div class="hero-grid">
				<div class="hero-copy">
					<span class="eyebrow"><span class="dot"></span> <?php echo esc_html( vlac_opt( 'cro_eyebrow', 'Cronometraje de carreras' ) ); ?></span>
					<h1><?php echo wp_kses_post( vlac_opt( 'cro_title', 'Inscripciones, <span class="accent">cronometraje</span> y resultados en vivo' ) ); ?></h1>
					<p class="lead"><?php echo esc_html( vlac_opt( 'cro_sub', 'Organiza tu carrera de principio a fin: vende inscripciones en tiendas y en línea, marca los tiempos con el teléfono en cada punto de control y publica los resultados al instante.' ) ); ?></p>
					<div class="hero-cta">
						<a class="btn btn-red btn-lg" href="<?php echo esc_url( vlac_cta_url( 'hero_cta1_url' ) ); ?>"><?php echo esc_html( vlac_opt( 'hero_cta1_txt', 'Prueba gratis' ) ); ?></a>
						<a class="btn btn-ghost" href="<?php echo esc_url( vlac_opt( 'hero_cta2_url', '#' ) ); ?>"><?php echo esc_html( vlac_opt( 'hero_cta2_txt', 'Ver una demo' ) ); ?></a>
					</div>
					<div class="hero-note">
						<?php echo $check; ?>
						Funciona sin internet · Resultados públicos · Inscripción por WhatsApp
					</div>
				</div>

				<div class="montage cro-montage" aria-label="Cronometraje de carreras de Vlac Systems">
					<div class="monitor">
						<div class="screen">
							<div class="browserbar"><i></i><i></i><i></i><span class="url">carreras.tuclub.com</span></div>
							<?php $cro_dev( 'cro-portal-inicio.png', '16/10', 'cro_img_portal_inicio' ); ?>
						</div>
						<div class="stand-neck"></div>
						<div class="stand"></div>
					</div>
					<div class="tablet">
						<span class="badge">Resultados en vivo</span>
						<div class="tscreen"><?php $cro_dev( 'cro-resultados.png', '16/10', 'cro_img_resultados' ); ?></div>
					</div>
					<div class="phone">
						<div class="pscreen"><?php $cro_dev( 'cro-marker-meta.png', '9/19.5', 'cro_img_marker_meta' ); ?></div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="section section-alt">
		<div class="wrap">
			<div class="sec-head">
				<div class="sec-kicker">Cómo funciona</div>
				<h2>De la inscripción a la meta</h2>
				<p>Todo el equipo de la carrera trabaja sobre la misma lista de corredores, desde la venta del primer código hasta el último tiempo.</p>
			</div>
			<div class="cro-steps">
				<div class="cro-step">
					<span class="cro-num">01</span>
					<div class="cro-ic"><svg viewBox="0 0 24 24" fill="none"><path d="M4 22V4a1 1 0 011-1h12l-2 4 2 4H5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
					<h3>Publicas la carrera</h3>
					<p>Fecha, ruta, distancia, desnivel, categorías con su precio y cupo, y las preguntas que quieras hacerle al corredor.</p>
				</div>
				<div class="cro-step">
					<span class="cro-num">02</span>
					<div class="cro-ic"><svg viewBox="0 0 24 24" fill="none"><path d="M20 12V8H6a2 2 0 010-4h12v4M4 6v12a2 2 0 002 2h14v-4M18 12a2 2 0 000 4h4v-4h-4z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
					<h3>Vendes las inscripciones</h3>
					<p>En tiendas y clubes con códigos, o directamente en el portal de carreras. Cada venta queda ligada a su punto y a su vendedor.</p>
				</div>
				<div class="cro-step">
					<span class="cro-num">03</span>
					<div class="cro-ic"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="13" r="8" stroke="currentColor" stroke-width="1.7"/><path d="M12 9v4l2.5 2.5M10 2h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
					<h3>Marcas con el teléfono</h3>
					<p>En cada punto de control alguien toca el dorsal al pasar el corredor. Sin internet se guarda en el teléfono y se sube al volver la señal.</p>
				</div>
				<div class="cro-step">
					<span class="cro-num">04</span>
					<div class="cro-ic"><svg viewBox="0 0 24 24" fill="none"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 01-10 0V4zM17 5h3v2a3 3 0 01-3 3M7 5H4v2a3 3 0 003 3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
					<h3>Publicas los resultados</h3>
					<p>La tabla se arma sola por general, rama, categoría y equipo. Cada corredor recibe su tiempo y sus posiciones por correo.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="wrap">
			<div class="sec-head">
				<div class="sec-kicker">Inscripciones</div>
				<h2>Vende en tiendas y en línea, sin perder la cuenta</h2>
			</div>
			<div class="cro-rows">
				<div class="cro-row">
					<div class="cro-row-text">
						<h3>Códigos por punto de inscripción</h3>
						<p>Generas lotes de códigos y los entregas a tiendas de bicicletas, clubes o vendedores. El panel te dice cuántos vendió cada punto, cuánto te pagó y cuánto falta por cobrar.</p>
						<ul>
							<li><?php echo $check; ?>Lotes por categoría o para cualquier categoría</li>
							<li><?php echo $check; ?>Cobro al punto desde el mismo panel</li>
							<li><?php echo $check; ?>El vendedor envía el código por WhatsApp</li>
						</ul>
					</div>
					<div class="cro-row-media"><?php $cro_shot( 'cro-codigos.png', '', 'cro_img_codigos' ); ?></div>
				</div>

				<div class="cro-row reverse">
					<div class="cro-row-text">
						<h3>Formulario a tu medida</h3>
						<p>Eliges qué datos son obligatorios, cuáles opcionales y cuáles no pedir, y agregas tus propias preguntas: tipo de bicicleta, tipo de sangre, talla de playera o si es su primera carrera.</p>
					</div>
					<div class="cro-row-media"><?php $cro_shot( 'cro-formulario.png', '', 'cro_img_formulario' ); ?></div>
				</div>

				<div class="cro-row">
					<div class="cro-row-text">
						<h3>Todos tus inscritos, ordenados</h3>
						<p>Ves los cupos por categoría, los equipos y las tallas de playera para el kit. Cada corredor tiene su dorsal, su código y su responsiva firmada.</p>
						<ul>
							<li><?php echo $check; ?>Listas por categoría, equipo o talla</li>
							<li><?php echo $check; ?>Descarga de la lista</li>
							<li><?php echo $check; ?>Inscripción rápida en el lugar, con firma en pantalla</li>
						</ul>
					</div>
					<div class="cro-row-media"><?php $cro_shot( 'cro-inscritos.png', '', 'cro_img_inscritos' ); ?></div>
				</div>
			</div>
		</div>
	</section>

	<section class="section cro-dark">
		<div class="wrap">
			<div class="sec-head">
				<div class="sec-kicker">El día de la carrera</div>
				<h2>Un teléfono en cada punto de control</h2>
				<p>La app de cronometraje muestra un botón por dorsal. Basta con tocarlo cuando el corredor pasa; si no hay señal, la marca se guarda y se sube después.</p>
			</div>
			<div class="cro-phones">
				<?php
				$cro_phone( 'cro-marker-carreras.png', 'Carreras listas sin internet', 'cro_img_marker_carreras' );
				$cro_phone( 'cro-marker-puntos.png', 'Elige su punto de control', 'cro_img_marker_puntos' );
				$cro_phone( 'cro-marker-meta.png', 'Un toque por dorsal', 'cro_img_marker_meta' );
				?>
			</div>
			<div class="cro-rows" style="margin-top:64px;">
				<div class="cro-row">
					<div class="cro-row-text">
						<h3>Salidas y puntos de control</h3>
						<p>La salida puede ser en masa o por grupos. Defines los puntos con su kilómetro y mandas a cada cronometrista el enlace de su pantalla por WhatsApp.</p>
						<ul>
							<li><?php echo $check; ?>Salida única o por hits de categorías</li>
							<li><?php echo $check; ?>Marcaje con botones o a mano</li>
							<li><?php echo $check; ?>Exportación de las marcas en CSV</li>
						</ul>
					</div>
					<div class="cro-row-media"><?php $cro_shot( 'cro-cronometraje.png', '', 'cro_img_cronometraje' ); ?></div>
				</div>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="wrap">
			<div class="sec-head">
				<div class="sec-kicker">Resultados</div>
				<h2>Resultados en vivo para el público</h2>
				<p>Mientras la carrera corre, la tabla se actualiza sola. Al terminar, cada corredor tiene su página con su tiempo y sus posiciones.</p>
			</div>
			<div class="cro-rows">
				<div class="cro-row">
					<div class="cro-row-text">
						<h3>Clasificación por rama, categoría y equipo</h3>
						<p>El organizador ve cuántos salieron, cuántos pasaron por cada punto y cuántos siguen en carrera, con la diferencia de tiempo contra el primero.</p>
						<ul>
							<li><?php echo $check; ?>Actualización automática cada 10 segundos</li>
							<li><?php echo $check; ?>Descarga de resultados</li>
							<li><?php echo $check; ?>Correo al corredor con su tiempo al llegar a la meta</li>
						</ul>
					</div>
					<div class="cro-row-media"><?php $cro_shot( 'cro-resultados.png', '', 'cro_img_resultados' ); ?></div>
				</div>
				<div class="cro-row reverse">
					<div class="cro-row-text">
						<h3>Un portal de carreras con tu marca</h3>
						<p>Tus corredores ven las próximas carreras, se inscriben entrando con su WhatsApp y buscan su resultado por nombre, dorsal o equipo.</p>
					</div>
					<div class="cro-row-media"><?php $cro_shot( 'cro-portal-resultados.png', '', 'cro_img_portal_resultados' ); ?></div>
				</div>
			</div>
		</div>
	</section>

	<section class="section section-alt">
		<div class="wrap">
			<div class="sec-head">
				<div class="sec-kicker">Más pantallas</div>
				<h2>Lo que ve el corredor y lo que ves tú</h2>
			</div>
			<div class="cro-shots">
				<?php
				$cro_shot( 'cro-portal-carrera.png', 'Página de la carrera', 'cro_img_portal_carrera' );
				$cro_shot( 'cro-portal-corredor.png', 'Resultado de cada corredor', 'cro_img_portal_corredor' );
				$cro_shot( 'cro-puntos.png', 'Puntos de inscripción y vendedores', 'cro_img_puntos' );
				$cro_shot( 'cro-venta-codigos.png', 'Venta de códigos en el punto', 'cro_img_venta_codigos' );
				?>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="wrap">
			<div class="cro-mini">
				<div class="cro-minic">
					<div class="cro-ic"><svg viewBox="0 0 24 24" fill="none"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
					<h3>Equipos y clubes</h3>
					<p>Los corredores eligen su equipo al inscribirse y la clasificación por equipo sale sola.</p>
				</div>
				<div class="cro-minic">
					<div class="cro-ic"><svg viewBox="0 0 24 24" fill="none"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg></div>
					<h3>Cuenta con WhatsApp</h3>
					<p>El corredor entra con su número; sus datos quedan guardados para la próxima carrera.</p>
				</div>
				<div class="cro-minic">
					<div class="cro-ic"><svg viewBox="0 0 24 24" fill="none"><path d="M5 12.55a11 11 0 0114.08 0M1.42 9a16 16 0 0121.16 0M8.53 16.11a6 6 0 016.95 0M12 20h.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
					<h3>Sin señal, sin problema</h3>
					<p>La lista de corredores se descarga antes de salir y las marcas se guardan en el teléfono hasta que haya conexión.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="section section-alt">
		<div class="wrap">
			<div class="cta-strip">
				<h2><?php echo esc_html( vlac_opt( 'cro_cta_title', '¿Organizas una carrera?' ) ); ?></h2>
				<p><?php echo esc_html( vlac_opt( 'cro_cta_sub', 'Te acompañamos a configurar tu primera carrera, desde la venta de inscripciones hasta la publicación de resultados.' ) ); ?></p>
				<a class="btn btn-red btn-lg" href="<?php echo esc_url( vlac_cta_url( 'cta_btn_url' ) ); ?>"><?php echo esc_html( vlac_opt( 'hdr_asesor_txt', 'Hablar con un asesor' ) ); ?></a>
			</div>
		</div>
	</section>

</div>

<?php
get_footer();
