<?php
/**
 * Template Name: Colegios
 *
 * @package Vlac_Systems
 */

get_header();

$img     = get_template_directory_uri() . '/assets/img';
$img_dir = get_template_directory() . '/assets/img/';

$col_src = function ( $file, $opt_key ) use ( $img, $img_dir ) {
	$url = $opt_key ? vlac_opt( $opt_key ) : '';
	if ( $url ) {
		return $url;
	}
	return file_exists( $img_dir . $file ) ? $img . '/' . $file : '';
};

$col_shot = function ( $file, $caption, $opt_key ) use ( $col_src ) {
	$src = $col_src( $file, $opt_key );
	echo '<figure class="col-shot"><div class="col-frame"><div class="bar"><i></i><i></i><i></i></div>';
	if ( $src ) {
		printf( '<img src="%s" alt="%s" loading="lazy" />', esc_url( $src ), esc_attr( $caption ) );
	} else {
		printf( '<div class="col-shot-ph">Elige la imagen en <b>Personalizar → Página Colegios</b><br>o sube <code>assets/img/%s</code></div>', esc_html( $file ) );
	}
	echo '</div>';
	if ( $caption ) {
		printf( '<figcaption>%s</figcaption>', esc_html( $caption ) );
	}
	echo '</figure>';
};

$col_phone = function ( $file, $caption, $opt_key ) use ( $col_src ) {
	$src = $col_src( $file, $opt_key );
	echo '<figure class="col-phone">';
	if ( $src ) {
		printf( '<div class="col-phone-body"><img src="%s" alt="%s" loading="lazy" /></div>', esc_url( $src ), esc_attr( $caption ) );
	} else {
		printf( '<div class="col-phone-body"><div class="col-dev-ph"><span>Imagen</span><code>%s</code></div></div>', esc_html( $file ) );
	}
	if ( $caption ) {
		printf( '<figcaption>%s</figcaption>', esc_html( $caption ) );
	}
	echo '</figure>';
};

$col_dev = function ( $file, $ratio, $opt_key ) use ( $col_src ) {
	$src = $col_src( $file, $opt_key );
	if ( $src ) {
		printf( '<img class="shot" src="%s" alt="" loading="lazy" />', esc_url( $src ) );
	} else {
		printf( '<div class="col-dev-ph" style="aspect-ratio:%s;"><span>Imagen</span><code>%s</code></div>', esc_attr( $ratio ), esc_html( $file ) );
	}
};

$check = '<svg viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<style>
	#col-page{--col-green:#2e9e5b;}
	#col-page .col-hero{position:relative;overflow:hidden;}
	#col-page .col-hero::before{content:"";position:absolute;inset:0;z-index:0;background:radial-gradient(700px 380px at 82% 8%,rgba(193,39,45,.07),transparent 60%),linear-gradient(180deg,#fff,var(--bg-alt));}
	#col-page .col-hero .hero-grid{position:relative;z-index:1;display:grid;grid-template-columns:1.02fr 1.15fr;gap:50px;align-items:center;padding:66px 0 88px;}
	#col-page .col-hero h1{font-size:clamp(32px,4.4vw,50px);font-weight:800;}
	#col-page .col-hero .lead{color:var(--muted);font-size:18px;margin:20px 0 8px;max-width:520px;}
	#col-page .col-hero .hero-cta{display:flex;gap:14px;flex-wrap:wrap;margin-top:28px;}
	#col-page .col-hero .hero-note{display:flex;align-items:center;gap:8px;font-size:13.5px;color:var(--muted);margin-top:22px;}
	#col-page .col-hero .hero-note svg{width:16px;height:16px;color:var(--col-green);}

	#col-page .col-dev-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;background:#eef0f3;color:var(--muted);text-align:center;padding:12px;font-size:11px;}
	#col-page .col-dev-ph code{font-size:9.5px;color:var(--red-dark);background:var(--red-soft);padding:2px 6px;border-radius:5px;word-break:break-all;}
	#col-page .col-montage .screen .col-dev-ph{aspect-ratio:16/10;font-size:13px;}
	#col-page .col-montage .phone .col-dev-ph{aspect-ratio:9/19.5;}

	#col-page .col-frame{background:#fff;border:1px solid #d9d9de;border-radius:14px;overflow:hidden;box-shadow:var(--shadow-lg);}
	#col-page .col-frame .bar{display:flex;align-items:center;gap:6px;padding:9px 12px;background:#f3f3f5;border-bottom:1px solid #e6e6ea;}
	#col-page .col-frame .bar i{width:10px;height:10px;border-radius:50%;background:#d6d6dc;display:block;}
	#col-page .col-frame img{width:100%;height:auto;display:block;}

	#col-page .col-steps{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;}
	#col-page .col-step{position:relative;background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:28px 22px;transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease;}
	#col-page .col-step:hover{transform:translateY(-4px);box-shadow:var(--shadow-md);border-color:#e0d0d0;}
	#col-page .col-step .col-num{position:absolute;top:20px;right:22px;font-family:'Manrope';font-weight:800;font-size:34px;color:var(--line-soft);line-height:1;}
	#col-page .col-ic{width:52px;height:52px;border-radius:13px;background:var(--red-soft);display:grid;place-items:center;margin-bottom:18px;}
	#col-page .col-ic svg{width:26px;height:26px;color:var(--red);}
	#col-page .col-step h3{font-size:17px;font-weight:700;margin-bottom:8px;}
	#col-page .col-step p{color:var(--muted);font-size:14.5px;}

	#col-page .col-rows{display:flex;flex-direction:column;gap:64px;}
	#col-page .col-row{display:grid;grid-template-columns:1fr 1.15fr;gap:46px;align-items:center;}
	#col-page .col-row.reverse .col-row-text{order:2;}
	#col-page .col-row.reverse .col-row-media{order:1;}
	#col-page .col-row-text h3{font-size:clamp(20px,2.4vw,26px);font-weight:800;}
	#col-page .col-row-text p{color:var(--muted);font-size:16.5px;margin-top:14px;max-width:440px;}
	#col-page .col-row-text ul{list-style:none;margin-top:18px;display:flex;flex-direction:column;gap:9px;}
	#col-page .col-row-text li{display:flex;align-items:flex-start;gap:9px;color:var(--ink);font-size:14.5px;}
	#col-page .col-row-text li svg{width:16px;height:16px;color:var(--red);flex:none;margin-top:3px;}

	#col-page .col-shots{display:grid;grid-template-columns:repeat(2,1fr);gap:26px;}
	#col-page .col-shot{margin:0;}
	#col-page .col-shot figcaption,#col-page .col-phone figcaption{margin-top:14px;font-family:'Manrope';font-weight:600;font-size:15px;color:var(--ink-strong);text-align:center;}
	#col-page .col-shot-ph{padding:52px 20px;text-align:center;color:var(--muted);font-size:14px;background:var(--bg-alt);}
	#col-page .col-shot-ph code{display:inline-block;margin-top:8px;font-size:13px;color:var(--red-dark);background:var(--red-soft);padding:4px 10px;border-radius:6px;}

	#col-page .col-phones{display:flex;justify-content:center;gap:34px;flex-wrap:wrap;}
	#col-page .col-phone{margin:0;width:250px;}
	#col-page .col-phone-body{background:#15171a;border-radius:34px;padding:10px;box-shadow:var(--shadow-lg);}
	#col-page .col-phone-body img{width:100%;height:auto;display:block;border-radius:25px;}
	#col-page .col-phone-body .col-dev-ph{aspect-ratio:9/19.5;border-radius:25px;}

	#col-page .col-mini{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;}
	#col-page .col-minic{background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:26px 22px;}
	#col-page .col-minic .col-ic{width:44px;height:44px;border-radius:11px;margin-bottom:14px;}
	#col-page .col-minic .col-ic svg{width:22px;height:22px;}
	#col-page .col-minic h3{font-size:16px;font-weight:700;margin-bottom:7px;}
	#col-page .col-minic p{color:var(--muted);font-size:14px;}

	@media (max-width:900px){
		#col-page .col-hero .hero-grid{grid-template-columns:1fr;gap:34px;padding:52px 0 56px;}
		#col-page .col-steps,#col-page .col-shots,#col-page .col-mini{grid-template-columns:1fr;}
		#col-page .col-row{grid-template-columns:1fr;gap:22px;}
		#col-page .col-row.reverse .col-row-text,#col-page .col-row.reverse .col-row-media{order:0;}
	}
	@media (max-width:560px){
		#col-page .col-phone{width:200px;}
	}
</style>

<div id="col-page">

	<section class="col-hero">
		<div class="wrap">
			<div class="hero-grid">
				<div class="hero-copy">
					<span class="eyebrow"><span class="dot"></span> <?php echo esc_html( vlac_opt( 'col_eyebrow', 'Colegios' ) ); ?></span>
					<h1><?php echo wp_kses_post( vlac_opt( 'col_title', 'Tu colegio <span class="accent">en orden</span>, de la inscripción a la nota' ) ); ?></h1>
					<p class="lead"><?php echo esc_html( vlac_opt( 'col_sub', 'Alumnos, colegiaturas, cobros, asistencia y tareas en un solo sistema. Los encargados pagan en caja, en el banco o en línea, y cada alumno entra a su propio portal educativo.' ) ); ?></p>
					<div class="hero-cta">
						<a class="btn btn-red btn-lg" href="<?php echo esc_url( vlac_cta_url( 'hero_cta1_url' ) ); ?>"><?php echo esc_html( vlac_opt( 'hero_cta1_txt', 'Prueba gratis' ) ); ?></a>
						<a class="btn btn-ghost" href="<?php echo esc_url( vlac_opt( 'hero_cta2_url', '#' ) ); ?>"><?php echo esc_html( vlac_opt( 'hero_cta2_txt', 'Ver una demo' ) ); ?></a>
					</div>
					<div class="hero-note">
						<?php echo $check; ?>
						Cuotas al día · Portal para alumnos · Facturación FEL
					</div>
				</div>

				<div class="montage col-montage" aria-label="Sistema para colegios de Vlac Systems">
					<div class="monitor">
						<div class="screen">
							<div class="browserbar"><i></i><i></i><i></i><span class="url">tucolegio.vlac.app</span></div>
							<?php $col_dev( 'col-alumnos.png', '16/10', 'col_img_alumnos' ); ?>
						</div>
						<div class="stand-neck"></div>
						<div class="stand"></div>
					</div>
					<div class="tablet">
						<span class="badge">Portal del alumno</span>
						<div class="tscreen"><?php $col_dev( 'col-portal-tareas.png', '16/10', 'col_img_portal_tareas' ); ?></div>
					</div>
					<div class="phone">
						<div class="pscreen"><?php $col_dev( 'col-movil-tareas.png', '9/19.5', 'col_img_movil_tareas' ); ?></div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="section section-alt">
		<div class="wrap">
			<div class="sec-head">
				<div class="sec-kicker">Cómo funciona</div>
				<h2>Inscribes, cobras y das clases desde el mismo lugar</h2>
				<p>La secretaría, la tesorería y los maestros trabajan sobre los mismos alumnos, sin hojas de cálculo sueltas.</p>
			</div>
			<div class="col-steps">
				<div class="col-step">
					<span class="col-num">01</span>
					<div class="col-ic"><svg viewBox="0 0 24 24" fill="none"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM19 8v6M22 11h-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
					<h3>Inscribes a tus alumnos</h3>
					<p>Cargas el listado desde Excel o los inscribes uno por uno, con su grado, sección y encargados. La colegiatura genera sola las cuotas del ciclo.</p>
				</div>
				<div class="col-step">
					<span class="col-num">02</span>
					<div class="col-ic"><svg viewBox="0 0 24 24" fill="none"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
					<h3>Cobras como le quede al encargado</h3>
					<p>En la caja del colegio, con el reporte del banco o con la boleta que el encargado sube desde el portal. Cada pago abona a sus cuotas.</p>
				</div>
				<div class="col-step">
					<span class="col-num">03</span>
					<div class="col-ic"><svg viewBox="0 0 24 24" fill="none"><path d="M4 19.5A2.5 2.5 0 016.5 17H20M4 19.5A2.5 2.5 0 006.5 22H20V2H6.5A2.5 2.5 0 004 4.5v15z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
					<h3>Los maestros dan seguimiento</h3>
					<p>Toman asistencia en un clic, publican tareas y calificaciones, y el alumno las ve en su portal desde el teléfono.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="wrap">
			<div class="sec-head">
				<div class="sec-kicker">Secretaría</div>
				<h2>Cada alumno con su ficha completa</h2>
			</div>
			<div class="col-rows">
				<div class="col-row">
					<div class="col-row-text">
						<h3>Alumnos y encargados</h3>
						<p>La ficha reúne los datos del alumno, su grado y sección, y los encargados con su teléfono y correo. Desde ahí mismo le creas su usuario para el portal.</p>
						<ul>
							<li><?php echo $check; ?>Importación del listado desde Excel</li>
							<li><?php echo $check; ?>Acceso al portal enviado por WhatsApp</li>
							<li><?php echo $check; ?>Búsqueda por nombre, carné, grado o encargado</li>
						</ul>
					</div>
					<div class="col-row-media"><?php $col_shot( 'col-ficha-alumno.png', '', 'col_img_ficha' ); ?></div>
				</div>

				<div class="col-row reverse">
					<div class="col-row-text">
						<h3>Colegiaturas con sus cuotas</h3>
						<p>Defines el pago mensual, la inscripción, los libros y el horario semanal. Los cursos incluidos quedan asignados a todos los alumnos de la colegiatura, sin cobro aparte.</p>
						<ul>
							<li><?php echo $check; ?>Inscripción y productos de inscripción</li>
							<li><?php echo $check; ?>Cupo de alumnos y fechas del ciclo</li>
							<li><?php echo $check; ?>Opción de venderla en línea</li>
						</ul>
					</div>
					<div class="col-row-media"><?php $col_shot( 'col-colegiatura-detalle.png', '', 'col_img_colegiatura' ); ?></div>
				</div>

				<div class="col-row">
					<div class="col-row-text">
						<h3>Asistencia en un clic</h3>
						<p>El maestro abre su grado, marca a todos como presentes y corrige solo las excepciones. El estado de pago de cada alumno se ve en la misma lista.</p>
						<ul>
							<li><?php echo $check; ?>Presente, ausente, tarde, justificado y reposición</li>
							<li><?php echo $check; ?>Historial por fecha</li>
						</ul>
					</div>
					<div class="col-row-media"><?php $col_shot( 'col-asistencia.png', '', 'col_img_asistencia' ); ?></div>
				</div>
			</div>
		</div>
	</section>

	<section class="section section-alt">
		<div class="wrap">
			<div class="sec-head">
				<div class="sec-kicker">Tesorería</div>
				<h2>Tres formas de cobrar, una sola cuenta</h2>
				<p>No importa por dónde entre el pago: abona a las cuotas del alumno y queda en el cierre de caja.</p>
			</div>
			<div class="col-rows">
				<div class="col-row">
					<div class="col-row-text">
						<h3>En la caja del colegio</h3>
						<p>Buscas al alumno, ves sus cuotas pendientes con recargo y descuento, marcas las que paga y emites el recibo o la factura.</p>
						<ul>
							<li><?php echo $check; ?>Varias cuotas en un solo pago</li>
							<li><?php echo $check; ?>Estado de cuenta descargable</li>
							<li><?php echo $check; ?>Cobro de mora junto con las cuotas</li>
						</ul>
					</div>
					<div class="col-row-media"><?php $col_shot( 'col-caja-cuotas.png', '', 'col_img_caja' ); ?></div>
				</div>

				<div class="col-row reverse">
					<div class="col-row-text">
						<h3>Con el reporte del banco</h3>
						<p>Importas el archivo de pagos que te manda el banco. Cada plantilla indica en qué columna vienen el carné, el monto, la mora y la boleta, y el sistema aplica cada pago a su alumno.</p>
					</div>
					<div class="col-row-media"><?php $col_shot( 'col-pagos-banco.png', '', 'col_img_banco' ); ?></div>
				</div>

				<div class="col-row">
					<div class="col-row-text">
						<h3>En línea, con la boleta</h3>
						<p>El encargado deposita, sube su boleta desde el portal y elige qué cuotas paga. Tesorería revisa contra el estado de cuenta y aprueba; al aprobar, el pago entra a la caja que elijas.</p>
					</div>
					<div class="col-row-media"><?php $col_shot( 'col-pagos-en-linea.png', '', 'col_img_en_linea' ); ?></div>
				</div>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="wrap">
			<div class="sec-head">
				<div class="sec-kicker">Portal educativo</div>
				<h2>Un portal para el alumno, en su teléfono</h2>
				<p>Cada alumno entra con el usuario que le da el colegio. Ve sus tareas, sus notas, sus cursos y lo que tiene pendiente de pago.</p>
			</div>
			<div class="col-phones">
				<?php
				$col_phone( 'col-movil-tareas.png', 'Sus tareas y su promedio', 'col_img_movil_tareas' );
				$col_phone( 'col-movil-cursos.png', 'Sus cursos', 'col_img_movil_cursos' );
				?>
			</div>
			<div class="col-rows" style="margin-top:64px;">
				<div class="col-row">
					<div class="col-row-text">
						<h3>Tareas con nota automática</h3>
						<p>El maestro arma la tarea con sus preguntas, la nota mínima, los intentos y la duración. El alumno la resuelve en el portal y ve su nota al terminar.</p>
						<ul>
							<li><?php echo $check; ?>Tareas, módulos y asignaciones por curso</li>
							<li><?php echo $check; ?>Revisión de entregas por el maestro</li>
						</ul>
					</div>
					<div class="col-row-media"><?php $col_shot( 'col-portal-nota.png', '', 'col_img_portal_nota' ); ?></div>
				</div>
				<div class="col-row reverse">
					<div class="col-row-text">
						<h3>Inscripción en línea</h3>
						<p>Publicas los cursos con cupo y el interesado se inscribe desde el portal: ve fechas, horario y costo, deposita y sube su comprobante. El colegio confirma el pago y le avisa.</p>
					</div>
					<div class="col-row-media"><?php $col_shot( 'col-portal-inscripcion.png', '', 'col_img_portal_inscripcion' ); ?></div>
				</div>
			</div>
		</div>
	</section>

	<section class="section section-alt">
		<div class="wrap">
			<div class="sec-head">
				<div class="sec-kicker">Más pantallas</div>
				<h2>Todo el colegio en un mismo panel</h2>
			</div>
			<div class="col-shots">
				<?php
				$col_shot( 'col-alumnos.png', 'Listado de alumnos por grado', 'col_img_alumnos' );
				$col_shot( 'col-caja-colegiaturas.png', 'Cobro de colegiaturas en caja', 'col_img_caja_lista' );
				$col_shot( 'col-cursos-extra.png', 'Cursos extra con su propio cobro', 'col_img_extras' );
				$col_shot( 'col-evaluaciones.png', 'Entregas y calificaciones', 'col_img_evaluaciones' );
				?>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="wrap">
			<div class="col-mini">
				<div class="col-minic">
					<div class="col-ic"><svg viewBox="0 0 24 24" fill="none"><path d="M6 3h9l3 3v15l-2-1.4L14 21l-2-1.4L10 21l-2-1.4L6 21V3z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M9 8h6M9 12h6M9 16h3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></div>
					<h3>Factura electrónica</h3>
					<p>Los cobros salen con recibo del colegio o factura FEL, desde la misma caja.</p>
				</div>
				<div class="col-minic">
					<div class="col-ic"><svg viewBox="0 0 24 24" fill="none"><path d="M21 12a9 9 0 11-3.5-7.1L21 3v6h-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
					<h3>Saldo a favor</h3>
					<p>Si el encargado paga de más, el saldo queda a su favor y se usa en las siguientes cuotas de sus hijos.</p>
				</div>
				<div class="col-minic">
					<div class="col-ic"><svg viewBox="0 0 24 24" fill="none"><path d="M3 21V9l9-6 9 6v12M3 21h18M9 21v-6h6v6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
					<h3>Varias sedes</h3>
					<p>Asignas cada colegiatura a sus sedes y cada sede cobra en su propia caja.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="section section-alt">
		<div class="wrap">
			<div class="cta-strip">
				<h2><?php echo esc_html( vlac_opt( 'col_cta_title', 'Empieza el próximo ciclo con todo en orden' ) ); ?></h2>
				<p><?php echo esc_html( vlac_opt( 'col_cta_sub', 'Te ayudamos a cargar tus alumnos y colegiaturas para que el primer cobro ya salga del sistema.' ) ); ?></p>
				<a class="btn btn-red btn-lg" href="<?php echo esc_url( vlac_cta_url( 'cta_btn_url' ) ); ?>"><?php echo esc_html( vlac_opt( 'hero_cta1_txt', 'Prueba gratis' ) ); ?></a>
			</div>
		</div>
	</section>

</div>

<?php
get_footer();
