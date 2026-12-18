<?php
/**
 * Cabecera del sitio.
 *
 * @package Vlac_Systems
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- HEADER -->
<header>
	<div class="wrap">
		<nav class="nav" aria-label="<?php esc_attr_e( 'Principal', 'vlac-systems' ); ?>">

			<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> inicio">
				<span class="logo-chip">
					<?php
					if ( has_custom_logo() ) {
						$logo_id  = get_theme_mod( 'custom_logo' );
						$logo_src = wp_get_attachment_image_src( $logo_id, 'full' );
						if ( $logo_src ) {
							printf(
								'<img src="%s" alt="%s" />',
								esc_url( $logo_src[0] ),
								esc_attr( get_bloginfo( 'name' ) )
							);
						}
					} else {
						printf(
							'<img src="%s" alt="%s" />',
							esc_url( get_template_directory_uri() . '/assets/img/logo.png' ),
							esc_attr__( 'Logo Vlac Systems', 'vlac-systems' )
						);
					}
					?>
				</span>
				<span class="logo-text">
					<span class="l1"><b>Vlac</b> Systems</span>
				</span>
			</a>

			<div class="menu">
				<div class="menu-item">
					<button class="menu-link" aria-haspopup="true" aria-expanded="false">
						Aplicaciones
						<svg class="chev" width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</button>
					<div class="mega" role="menu">
						<div class="mega-grid">
							<div class="mega-col">
								<h5>Facturación y ventas</h5>
								<a href="<?php echo esc_url( home_url( '/facturacion/' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M6 3h9l3 3v15l-2-1.4L14 21l-2-1.4L10 21l-2-1.4L6 21V3z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M9 8h6M9 12h6M9 16h3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>Facturador FEL</a>
								<a href="<?php echo esc_url( home_url( '/ventas-clientes/' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Gestión de ventas y clientes</a>
								<a href="<?php echo esc_url( home_url( '/contratos/' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M4 20h16M6 16l8-8 3 3-8 8H6v-3z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Gestión de contratos</a>
								<a href="<?php echo esc_url( home_url( '/venta-en-linea/' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M3 6h18l-1.5 9h-13L3 6zM3 6L2.4 3.5H1" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9" cy="19" r="1.5" stroke="currentColor" stroke-width="1.6"/><circle cx="17" cy="19" r="1.5" stroke="currentColor" stroke-width="1.6"/></svg>Venta en línea</a>
							</div>
							<div class="mega-col">
								<h5>Compras e inventario</h5>
								<a href="<?php echo esc_url( home_url( '/compras-proveedores/' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M3 7h11v8H3zM14 10h4l3 3v2h-7z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><circle cx="7" cy="18" r="1.6" stroke="currentColor" stroke-width="1.6"/><circle cx="17.5" cy="18" r="1.6" stroke="currentColor" stroke-width="1.6"/></svg>Gestión de compras y proveedores</a>
								<a href="<?php echo esc_url( home_url( '/inventario/' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3zm0 0v18M4 7.5l8 4.5 8-4.5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>Gestión de inventario y productos</a>
							</div>
							<div class="mega-col">
								<h5>Finanzas e informes</h5>
								<a href="<?php echo esc_url( home_url( '/financiera/' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Gestión financiera</a>
								<a href="<?php echo esc_url( home_url( '/informes/' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>Informes</a>
							</div>
							<div class="mega-col">
								<h5>Administración</h5>
								<a href="<?php echo esc_url( home_url( '/usuarios/' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><circle cx="9" cy="8" r="4" stroke="currentColor" stroke-width="1.6"/><path d="M2 21a7 7 0 0114 0M16 11l2 2 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Gestión de usuarios</a>
								<a href="<?php echo esc_url( home_url( '/sucursales/' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M3 21V9l9-6 9 6v12M3 21h18M9 21v-6h6v6M7 12h.01M12 12h.01M17 12h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>Múltiples sucursales</a>
								<a href="<?php echo esc_url( home_url( '/control-de-asistencia/' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><rect x="4" y="3" width="16" height="18" rx="3" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="1.6"/><path d="M7 18a5 5 0 0110 0" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>Control de asistencia y nómina</a>
							</div>
						</div>
						<div class="mega-foot">
							<p><strong>Todo en una sola plataforma.</strong> Con la marca y el flujo de tu negocio.</p>
							<a class="btn btn-red" href="<?php echo esc_url( vlac_cta_url( 'hdr_cta_url' ) ); ?>"><?php echo esc_html( vlac_opt( 'hdr_cta_txt', 'Prueba gratis' ) ); ?></a>
						</div>
					</div>
				</div>
				<div class="menu-item">
					<button class="menu-link" aria-haspopup="true" aria-expanded="false">
						Industrias
						<svg class="chev" width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</button>
					<div class="mega" role="menu">
						<div class="mega-grid">
							<div class="mega-col">
								<h5>Venta minorista</h5>
								<a href="<?php echo esc_url( vlac_page_url( 'punto-de-venta' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M4 7h16l-1 12H5L4 7zM8 7V5a4 4 0 018 0v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>Punto de venta</a>
								<a href="<?php echo esc_url( vlac_page_url( 'venta-de-ropa' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M8 4l-4 5 3 2v9h10v-9l3-2-4-5-3 2-1-1-1 1-3-2z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>Venta de ropa</a>
								<a href="<?php echo esc_url( vlac_page_url( 'ferreteria-y-vidrieria' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M6 9V6a2 2 0 012-2h2v6M14 4h2a2 2 0 012 2v3M4 9h16v11H4V9z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>Ferretería y vidriería</a>
							</div>
							<div class="mega-col">
								<h5>Alimentos y hospitalidad</h5>
								<a href="<?php echo esc_url( vlac_page_url( 'restaurantes' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M5 3v7a2 2 0 002 2v9M9 3v9M7 3v4M19 3c-2 0-3 3-3 6h3V3zm0 9v9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>Bar y Restaurantes</a>
								<a href="<?php echo esc_url( vlac_page_url( 'hoteles' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M3 21V8l9-4 9 4v13M3 21h18M9 21v-6h6v6M7 11h.01M12 11h.01M17 11h.01" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Hoteles y posadas</a>
							</div>
							<div class="mega-col">
								<h5>Servicios profesionales</h5>
								<a href="<?php echo esc_url( vlac_page_url( 'clinicas-y-hospitales' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M12 3v18M3 12h18M8 6h8v4H8zM8 14h8v4H8z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>Clínicas y hospitales</a>
								<a href="<?php echo esc_url( vlac_page_url( 'veterinarias' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M12 12a3 3 0 100-6 3 3 0 000 6zM5 21c0-3.9 3.1-7 7-7s7 3.1 7 7M6 6a2 2 0 11-2-2M20 4a2 2 0 11-2 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>Veterinarias</a>
								<a href="<?php echo esc_url( vlac_page_url( 'talleres' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M14 6l4 4-8 8H6v-4l8-8zM13 7l4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Talleres</a>
							</div>
							<div class="mega-col">
								<h5>Distribución</h5>
								<a href="<?php echo esc_url( vlac_page_url( 'venta-de-repuestos' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3zm0 0v18M4 7.5l8 4.5 8-4.5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>Venta de repuestos</a>
								<h5 style="margin-top:18px;">Educación y deporte</h5>
								<a href="<?php echo esc_url( vlac_page_url( 'colegios' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><path d="M2 9l10-5 10 5-10 5L2 9zM6 11v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5M22 9v6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Colegios</a>
								<a href="<?php echo esc_url( vlac_page_url( 'cronometraje' ) ); ?>"><svg class="ic" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="13" r="8" stroke="currentColor" stroke-width="1.6"/><path d="M12 9v4l2.5 2.5M10 2h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Cronometraje de carreras</a>
							</div>
						</div>
						<div class="mega-foot">
							<p><strong>¿No ves tu industria?</strong> Adaptamos Vlac Systems a tu operación.</p>
							<a class="btn btn-red" href="<?php echo esc_url( vlac_cta_url( 'hdr_asesor_url' ) ); ?>"><?php echo esc_html( vlac_opt( 'hdr_asesor_txt', 'Hablar con un asesor' ) ); ?></a>
						</div>
					</div>
				</div>
				<div class="menu-item"><a class="menu-link" href="<?php echo esc_url( home_url( '/precios/' ) ); ?>">Precios</a></div>
				<div class="menu-item"><a class="menu-link" href="<?php echo esc_url( vlac_clients_url() ); ?>">Nuestros clientes</a></div>
				<div class="menu-item">
					<button class="menu-link" aria-haspopup="true" aria-expanded="false">
						Agente
						<svg class="chev" width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</button>
					<div class="mega mega-sm" role="menu">
						<div class="agent-drop">
							<span class="agent-ic">
								<svg viewBox="0 0 24 24" fill="none"><path d="M7 8V4h10v4M7 16v4h10v-4M4 8h16v8H4V8z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M8 12h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
							</span>
							<div class="agent-body">
								<h5><?php echo esc_html( vlac_opt( 'agent_title', 'Agente de impresión' ) ); ?></h5>
								<p><?php echo esc_html( vlac_opt( 'agent_desc', VLAC_AGENT_DESC ) ); ?></p>
								<a class="btn btn-red" href="<?php echo esc_url( vlac_agent_url() ); ?>" download>
									<svg width="17" height="17" viewBox="0 0 24 24" fill="none"><path d="M12 3v12m0 0l-4.5-4.5M12 15l4.5-4.5M4 20h16" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<?php echo esc_html( vlac_opt( 'agent_btn_txt', 'Descargar agente' ) ); ?>
								</a>
								<span class="agent-note"><?php echo esc_html( vlac_agent_note() ); ?></span>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="nav-right">
				<div class="nav-search" id="navSearch">
					<button class="search-toggle" id="searchToggle" aria-label="<?php esc_attr_e( 'Buscar en el sitio', 'vlac-systems' ); ?>" aria-expanded="false" aria-controls="searchDrop">
						<svg width="19" height="19" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.9"/><path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/></svg>
					</button>
					<div class="search-drop" id="searchDrop">
						<?php get_search_form(); ?>
					</div>
				</div>
				<a class="btn btn-red" href="<?php echo esc_url( vlac_cta_url( 'hdr_cta_url' ) ); ?>"><?php echo esc_html( vlac_opt( 'hdr_cta_txt', 'Prueba gratis' ) ); ?></a>
			</div>
			<button class="burger" id="burger" aria-label="<?php esc_attr_e( 'Abrir menú', 'vlac-systems' ); ?>" aria-expanded="false"><span></span><span></span><span></span></button>
		</nav>
	</div>
</header>

<!-- MOBILE PANEL -->
<div class="mobile-panel" id="mobilePanel">
	<div class="m-search"><?php get_search_form(); ?></div>
	<button class="m-acc-head" aria-expanded="false">Aplicaciones
		<svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
	</button>
	<div class="m-acc-body">
		<h6>Facturación y ventas</h6>
		<a href="<?php echo esc_url( home_url( '/facturacion/' ) ); ?>">Facturador FEL</a><a href="<?php echo esc_url( home_url( '/ventas-clientes/' ) ); ?>">Gestión de ventas y clientes</a><a href="<?php echo esc_url( home_url( '/contratos/' ) ); ?>">Gestión de contratos</a><a href="<?php echo esc_url( home_url( '/venta-en-linea/' ) ); ?>">Venta en línea</a>
		<h6>Compras e inventario</h6>
		<a href="<?php echo esc_url( home_url( '/compras-proveedores/' ) ); ?>">Gestión de compras y proveedores</a><a href="<?php echo esc_url( home_url( '/inventario/' ) ); ?>">Gestión de inventario y productos</a>
		<h6>Finanzas e informes</h6>
		<a href="<?php echo esc_url( home_url( '/financiera/' ) ); ?>">Gestión financiera</a><a href="<?php echo esc_url( home_url( '/informes/' ) ); ?>">Informes</a>
		<h6>Administración</h6>
		<a href="<?php echo esc_url( home_url( '/usuarios/' ) ); ?>">Gestión de usuarios</a><a href="<?php echo esc_url( home_url( '/sucursales/' ) ); ?>">Múltiples sucursales</a><a href="<?php echo esc_url( home_url( '/control-de-asistencia/' ) ); ?>">Control de asistencia y nómina</a>
	</div>
	<button class="m-acc-head" id="mAcc">Industrias
		<svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
	</button>
	<div class="m-acc-body" id="mAccBody">
		<h6>Venta minorista</h6>
		<a href="<?php echo esc_url( vlac_page_url( 'punto-de-venta' ) ); ?>">Punto de venta</a><a href="<?php echo esc_url( vlac_page_url( 'venta-de-ropa' ) ); ?>">Venta de ropa</a><a href="<?php echo esc_url( vlac_page_url( 'ferreteria-y-vidrieria' ) ); ?>">Ferretería y vidriería</a>
		<h6>Alimentos y hospitalidad</h6>
		<a href="<?php echo esc_url( vlac_page_url( 'restaurantes' ) ); ?>">Bar y Restaurantes</a><a href="<?php echo esc_url( vlac_page_url( 'hoteles' ) ); ?>">Hoteles y posadas</a>
		<h6>Servicios profesionales</h6>
		<a href="<?php echo esc_url( vlac_page_url( 'clinicas-y-hospitales' ) ); ?>">Clínicas y hospitales</a><a href="<?php echo esc_url( vlac_page_url( 'veterinarias' ) ); ?>">Veterinarias</a><a href="<?php echo esc_url( vlac_page_url( 'talleres' ) ); ?>">Talleres</a>
		<h6>Distribución</h6>
		<a href="<?php echo esc_url( vlac_page_url( 'venta-de-repuestos' ) ); ?>">Venta de repuestos</a>
		<h6>Educación y deporte</h6>
		<a href="<?php echo esc_url( vlac_page_url( 'colegios' ) ); ?>">Colegios</a><a href="<?php echo esc_url( vlac_page_url( 'cronometraje' ) ); ?>">Cronometraje de carreras</a>
	</div>
	<a class="m-link" href="<?php echo esc_url( home_url( '/precios/' ) ); ?>">Precios</a>
	<a class="m-link" href="<?php echo esc_url( vlac_clients_url() ); ?>">Nuestros clientes</a>
	<button class="m-acc-head" aria-expanded="false">Agente
		<svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
	</button>
	<div class="m-acc-body m-agent">
		<p><?php echo esc_html( vlac_opt( 'agent_desc', VLAC_AGENT_DESC ) ); ?></p>
		<a class="btn btn-red" href="<?php echo esc_url( vlac_agent_url() ); ?>" download>
			<svg width="17" height="17" viewBox="0 0 24 24" fill="none"><path d="M12 3v12m0 0l-4.5-4.5M12 15l4.5-4.5M4 20h16" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
			<?php echo esc_html( vlac_opt( 'agent_btn_txt', 'Descargar agente' ) ); ?>
		</a>
		<span class="agent-note"><?php echo esc_html( vlac_agent_note() ); ?></span>
	</div>
	<div class="mobile-cta">
		<a class="btn btn-red btn-lg" href="<?php echo esc_url( vlac_cta_url( 'hdr_cta_url' ) ); ?>"><?php echo esc_html( vlac_opt( 'hdr_cta_txt', 'Prueba gratis' ) ); ?></a>
	</div>
</div>
