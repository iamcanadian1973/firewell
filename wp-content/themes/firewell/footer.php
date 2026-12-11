<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Firewell
 */

?>

	</div><!-- #content -->

	<?php
	do_action( 'firewell_before_footer' );
	?>


	<!-- MAILCHIMP -->

	<style>

	.visuallyhidden {
		border: 0;
		clip: rect(0 0 0 0);
		height: 1px;
		margin: -1px;
		overflow: hidden;
		padding: 0;
		position: absolute;
		width: 1px;
	}

	:lang(en) .fr-disclaimer {
		display: none;
	}

	:lang(fr) .fr-disclaimer {
		display: inline;
	}

	.the-dispatch {
		display: flex;
		align-items: center;
		overflow: hidden;
	}

	.dispatch-icon {
		width: 30px;
		height: 115px;
		margin: -20px 0 0 -10px;
	}

	.dispatch-wordmark {
		width: 75%;
		padding: 1rem;
		max-width: 250px;
	}

	#mc_embed_signup {
		background-color: #0B212F;
		color: #fff;
	}

	#mc_embed_signup p {
		display: block;
		margin: 0;
		padding: 0 1.25rem 1.25rem;
		font-style: italic;
		max-width: 450px;
		font-size: 90%;
	}

	#mc-embedded-subscribe-form {
		padding: 1.25rem;
		max-width: 450px;
	}

	#mc_embed_signup_scroll {
		display: flex;
	}

	.mc-field-group {
		flex-grow: 2;
	}

	#mce-EMAIL {
		width: 100%;
		border: none;
		border-top-right-radius: 0;
		border-bottom-right-radius: 0;
	}

	#mc-embedded-subscribe {
		border-top-left-radius: 0;
		border-bottom-left-radius: 0;
		margin: 0;
	}

	@media screen and (min-width: 60em) {

			#mc_embed_signup {
				display: flex;
				justify-content: center;
				align-items: center;
				overflow: hidden;
			}

			#mc_embed_signup p {
				padding: 1.25rem;
				flex-basis: 20%;
			}

			#mc-embedded-subscribe-form {
				padding: 2rem;
				flex-basis: 50%;
			}

			.the-dispatch {
				overflow: visible;
			}

			.dispatch-wordmark {
				width: 100%;
				margin-top: -15px;
			}

			.dispatch-icon {
				width: 30px;
				height: 115px;
				margin: -20px 0;
			}

	}

	</style>

	<!-- Begin Mailchimp Signup Form -->
	<div id="mc_embed_signup">

		<div class="the-dispatch">
			<svg class="dispatch-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 11 42">
				<path d="M.007,28.461A6.29,6.29,0,0,0,1.873,32.93l1.688,1.677S2.529,32.013,5.337,29.39l3.575-3.332C10.643,24.338,11,23.494,11,21.314v-6.5A9.589,9.589,0,0,1,8.636,17.79c-1.779,1.6-5.708,5.174-6.816,6.147a6.127,6.127,0,0,0-1.813,4.5Z" fill="#faae1c"/>
				<path d="M1.82,19.477l7.412-6.911A6.442,6.442,0,0,0,11,8.121V0l-.274.708A14.051,14.051,0,0,1,7.063,6.04c-1.659,1.505-3.8,3.436-5.243,4.7a6.146,6.146,0,0,0,0,8.732Z" fill="#d73e27"/>
				<path d="M6.494,28.312,5.337,29.39C2.529,32.013,3.56,34.607,3.56,34.607L11,42V36.466a8.543,8.543,0,0,0-2.349-5.88Z" fill="#df8626"/>
			</svg>

			<svg class="dispatch-wordmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 83 19">
				<path d="M3.815,1.606V6.235H1.868V1.606H0V0H5.683V1.606Z" fill="#fff"/>
				<path d="M10.258,6.235V3.91H8.242V6.235H6.3V0H8.242V2.275h2.016V0h1.947V6.235Z" fill="#fff"/>
				<path d="M13.153,6.235V0h4.822V1.526H15.05v.818h2.313V3.871H15.05v.838h2.925V6.235Z" fill="#fff"/>
				<path d="M6.173,18.725H1.724V7.267h4.7c4.122,0,6.392,2.237,6.392,5.647C12.82,16.434,10.459,18.725,6.173,18.725Zm.019-8.69H5.3v5.922H6.373c1.78,0,2.851-.9,2.851-2.933C9.224,10.9,8.28,10.035,6.192,10.035Z" fill="#fff"/>
				<path d="M14.093,18.725V7.267h3.578V18.725Z" fill="#fff"/>
				<path d="M24.935,15.425c0-.55-.8-.715-2.125-1.1-1.67-.476-3.777-1.283-3.777-3.611,0-2.237,1.544-3.7,4.649-3.7a9.921,9.921,0,0,1,4.576,1.008L27.7,10.97a9.891,9.891,0,0,0-4-1.045c-.69,0-1.089.147-1.089.606,0,.531,1.089.788,2.215,1.1,1.8.514,3.687,1.3,3.687,3.5,0,2.291-1.707,3.868-4.994,3.868a10.369,10.369,0,0,1-4.667-1.027l.544-2.951a9.793,9.793,0,0,0,4.177,1.063C24.39,16.085,24.935,15.9,24.935,15.425Z" fill="#fff"/>
				<path d="M34.307,15.645H33.4v3.08H29.822V7.267h4.721c3.215,0,5.049,1.65,5.049,4.107C39.592,14.124,37.776,15.645,34.307,15.645Zm-.036-5.628H33.29v2.988l.908-.018c1.271-.018,1.852-.532,1.852-1.54C36.05,10.512,35.433,10.017,34.271,10.017Z" fill="#fff"/>
				<path d="M51.143,18.725H47.6l-.708-2.145h-3.85l-.672,2.145H38.849l3.9-11.458h4.558ZM45.005,9.852l-1.271,4.015H46.2Z" fill="#fff"/>
				<path d="M56.883,10.219v8.506H53.306V10.219H49.873V7.267H60.315v2.952Z" fill="#fff"/>
				<path d="M69.96,10.787a5.653,5.653,0,0,0-2.724-.77,2.673,2.673,0,0,0-2.8,2.952c0,1.851.962,3.006,2.8,3.006a5.533,5.533,0,0,0,2.887-.843l.781,3.1a9.541,9.541,0,0,1-3.85.77c-3.8,0-6.211-2-6.211-5.958,0-3.722,2.38-6.05,6.356-6.05a9.514,9.514,0,0,1,3.832.807Z" fill="#fff"/>
				<path d="M79.422,18.725V14.453h-3.7v4.272H72.141V7.267h3.577v4.18h3.7V7.267H83V18.725Z" fill="#fff"/>
			</svg>
		</div>
		<h2 class="visuallyhidden"><?php esc_html_e( 'The Dispatch', 'firewell' ); ?></h2>

	<form action="https://firewell.us19.list-manage.com/subscribe/post?u=f742c316cefe9c7b8a66aa321&amp;id=8f972af162" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="validate" target="_blank" novalidate>
			<div id="mc_embed_signup_scroll">
	<div class="mc-field-group">
		<label for="mce-EMAIL" class="visuallyhidden">Email Address</label>
		<input type="email" value="" name="EMAIL" class="required email" id="mce-EMAIL" placeholder="<?php esc_html_e( 'Email Address', 'firewell' ); ?>">
	</div>
	<div class="mc-field-group input-group" style="display:none!important;">
			<ul>
				<li><input type="checkbox" value="2" name="group[1073][2]" id="mce-group[1073]-1073-1" checked /><label for="mce-group[1073]-1073-1">Website Signup</label></li>
			</ul>
	</div>
	<div id="mce-responses" class="clear" style="display:none">
			<div class="response" id="mce-error-response" style="display:none"></div>
			<div class="response" id="mce-success-response" style="display:none"></div>
		</div>    <!-- real people should not fill this in and expect good things - do not remove this or risk form bot signups-->
	<div style="position: absolute; left: -5000px;" aria-hidden="true"><input type="text" name="b_f742c316cefe9c7b8a66aa321_8f972af162" tabindex="-1" value=""></div>
	<div class="clear"><input type="submit" value="<?php esc_html_e( 'Subscribe', 'firewell' ); ?>" name="subscribe" id="mc-embedded-subscribe" class="button"></div>
	 </div>
	</form>

	<p><?php esc_html_e( 'Sign up for our monthly newsletter to get the latest in firefighter health research.', 'firewell' ); ?> <span class="fr-disclaimer"><?php esc_html_e( 'Our Newsletter is only available in English.', 'firewell' ); ?></span></p>

	</div>

	<!--End mc_embed_signup-->

	<!-- /MAILCHIMP -->




	<footer id="colophon" class="site-footer" role="contentinfo">

		<?php
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'menu_id'        => 'footer-menu',
				'container'       => 'span',
				'menu_class'     => 'menu',
				'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
				'link_before'     => '<span>',
				'link_after'      => '</span>',
				'depth'           => 0,
			) );

		?>

		<div class="site-info">

			<span class="copyright-text"><?php printf( esc_html__( '&copy; %1$s FIREWELL. All rights reserved.', 'firewell' ), date( 'Y' ) ); ?></span>

			<?php
			wp_nav_menu( array(
				'theme_location' => 'copyright',
				'menu_id'        => 'copyright-menu',
				'container'       => 'span',
				'menu_class'     => 'menu',
				'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
				'link_before'     => '<span>',
				'link_after'      => '</span>',
				'depth'           => 0,
			) );

			?>

		</div><!-- .site-info -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
