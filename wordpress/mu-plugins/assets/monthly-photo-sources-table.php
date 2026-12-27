<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php esc_html_e( 'Monthly Guide Photo Sources', 'cws' ); ?></title>
	<style>
		body { margin: 0; background: #faf9f6; color: #242321; font: 1rem/1.5 system-ui, sans-serif; }
		main { max-width: 76rem; margin: auto; padding: 2rem clamp(1rem, 4vw, 3rem) 3rem; }
		h1 { margin: .75rem 0; font: 400 clamp(1.8rem, 4vw, 3rem)/1.14 Georgia, serif; }
		a { color: #244761; text-underline-offset: .18em; }
		a:focus-visible, [tabindex]:focus-visible { outline: 2px solid #244761; outline-offset: 3px; }
		nav { display: flex; flex-wrap: wrap; gap: .4rem 1rem; margin: 1.5rem 0; }
		.table-wrap { overflow-x: auto; }
		table { width: 100%; min-width: 40rem; border-collapse: collapse; font-size: .9rem; }
		th, td { padding: .7rem .85rem; border-bottom: 1px solid #d3cec4; text-align: start; vertical-align: top; }
		thead th { background: #244761; color: #fff; }
		tbody tr:first-child th { background: #eceee7; color: #233e36; }
		.file { overflow-wrap: anywhere; }
		td ul { margin: 0; padding-inline-start: 1.1em; }
		td li + li { margin-top: .5rem; }
		small { display: block; color: #58554e; }
	</style>
</head>
<body>
<main>
	<a href="<?php echo esc_url( get_permalink( $explore ) ); ?>"><?php esc_html_e( 'Explore China', 'cws' ); ?></a>
	<h1 id="photo-sources-title"><?php esc_html_e( 'Monthly Guide Photo Sources', 'cws' ); ?></h1>
	<nav aria-label="<?php esc_attr_e( 'Jump to month', 'cws' ); ?>">
		<?php foreach ( $groups as $slug => $group ) : ?>
			<a href="#<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $group['month'] ); ?></a>
		<?php endforeach; ?>
	</nav>
	<div class="table-wrap" role="region" aria-labelledby="photo-sources-title" tabindex="0">
		<table>
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Photo and source', 'cws' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Photographer', 'cws' ); ?></th>
					<th scope="col"><?php esc_html_e( 'License', 'cws' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Guide placement and edits', 'cws' ); ?></th>
				</tr>
			</thead>
			<?php foreach ( $groups as $slug => $group ) : ?>
				<tbody id="<?php echo esc_attr( $slug ); ?>">
					<tr><th scope="rowgroup" colspan="4"><?php echo esc_html( $group['month'] ); ?></th></tr>
					<?php foreach ( $group['rows'] as $row ) : ?>
						<tr>
							<th scope="row" class="file">
								<a class="source-page" href="<?php echo esc_url( $row['origin'] ); ?>"><?php echo esc_html( $row['title'] ); ?></a>
								<small><a class="original-file" href="<?php echo esc_url( cws_monthly_original_photo_url( $row['origin'] ) ); ?>"><?php esc_html_e( 'Original image', 'cws' ); ?></a></small>
							</th>
							<td><?php echo esc_html( $row['artist'] ); ?></td>
							<td>
								<?php if ( $row['licenseUrl'] ) : ?>
									<a href="<?php echo esc_url( $row['licenseUrl'] ); ?>"><?php echo esc_html( $row['license'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $row['license'] ); ?>
								<?php endif; ?>
							</td>
							<td><ul>
								<?php foreach ( $row['uses'] as list( $placement, $changes ) ) : ?>
									<li><?php echo esc_html( $placement ); ?><small><?php echo esc_html( $changes ); ?></small></li>
								<?php endforeach; ?>
							</ul></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			<?php endforeach; ?>
		</table>
	</div>
</main>
</body>
</html>
