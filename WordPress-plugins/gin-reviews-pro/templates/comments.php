<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}

echo GRP_Render::render_full_module( get_the_ID() );
