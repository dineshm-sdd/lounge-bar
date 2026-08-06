<?php
/**
 * The template for displaying comments
 *
 * @package Garage_Custom_Theme
 */

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password, return early without
 * loading the comments.
 */
if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area mt-5 pt-4 border-top">

	<?php if ( have_comments() ) : ?>
		<h3 class="comments-title mb-4">
			<?php
			$garage_comment_count = get_comments_number();
			if ( '1' === $garage_comment_count ) {
				printf(
					/* translators: 1: title. */
					esc_html__( 'One thought on &ldquo;%1$s&rdquo;', 'garage-theme' ),
					'<span>' . wp_kses_post( get_the_title() ) . '</span>'
				);
			} else {
				printf(
					/* translators: 1: comment count number, 2: title. */
					esc_html( _nx( '%1$s thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', $garage_comment_count, 'comments title', 'garage-theme' ) ),
					number_format_i18n( $garage_comment_count ),
					'<span>' . wp_kses_post( get_the_title() ) . '</span>'
				);
			}
			?>
		</h3>

		<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
			<nav id="comment-nav-above" class="comment-navigation mb-4" aria-label="<?php esc_attr_e( 'Comment navigation', 'garage-theme' ); ?>">
				<div class="nav-previous"><?php previous_comments_link( esc_html__( '&larr; Older Comments', 'garage-theme' ) ); ?></div>
				<div class="nav-next"><?php next_comments_link( esc_html__( 'Newer Comments &rarr;', 'garage-theme' ) ); ?></div>
			</nav>
		<?php endif; ?>

		<ol class="comment-list list-unstyled">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 50,
					'callback'    => 'garage_theme_comment_callback',
				)
			);
			?>
		</ol>

		<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
			<nav id="comment-nav-below" class="comment-navigation mt-4" aria-label="<?php esc_attr_e( 'Comment navigation', 'garage-theme' ); ?>">
				<div class="nav-previous"><?php previous_comments_link( esc_html__( '&larr; Older Comments', 'garage-theme' ) ); ?></div>
				<div class="nav-next"><?php next_comments_link( esc_html__( 'Newer Comments &rarr;', 'garage-theme' ) ); ?></div>
			</nav>
		<?php endif; ?>

	<?php endif; // have_comments() ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments alert alert-secondary"><?php esc_html_e( 'Comments are closed.', 'garage-theme' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'          => esc_html__( 'Leave a Comment', 'garage-theme' ),
			'title_reply_before'   => '<h3 id="reply-title" class="comment-reply-title mt-5 mb-3">',
			'title_reply_after'    => '</h3>',
			'comment_notes_before' => '<p class="comment-notes text-muted mb-3">' . esc_html__( 'Your email address will not be published. Required fields are marked *', 'garage-theme' ) . '</p>',
			'label_submit'         => esc_html__( 'Post Comment', 'garage-theme' ),
			'class_submit'         => 'btn btn-primary px-4',
			'class_form'           => 'comment-form',
			'fields'               => array(
				'author' => '<div class="row g-3 mb-3"><div class="col-md-6"><label for="author" class="form-label">' . esc_html__( 'Name', 'garage-theme' ) . ' <span class="required text-danger">*</span></label><input id="author" name="author" type="text" class="form-control" required /></div>',
				'email'  => '<div class="col-md-6"><label for="email" class="form-label">' . esc_html__( 'Email', 'garage-theme' ) . ' <span class="required text-danger">*</span></label><input id="email" name="email" type="email" class="form-control" required /></div></div>',
				'url'    => '',
			),
			'comment_field' => '<div class="mb-3"><label for="comment" class="form-label">' . esc_html__( 'Comment', 'garage-theme' ) . ' <span class="required text-danger">*</span></label><textarea id="comment" name="comment" class="form-control" rows="5" required></textarea></div>',
		)
	);
	?>

</div><!-- #comments -->

<?php
/**
 * Custom comment callback for cleaner output.
 */
function garage_theme_comment_callback( $comment, $args, $depth ) {
	$tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
	?>
	<<?php echo $tag; ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( 'comment-item mb-4 p-3 border rounded', $comment ); ?>>
		<article id="div-comment-<?php comment_ID(); ?>" class="comment-body">
			<footer class="comment-meta d-flex align-items-center gap-3 mb-2">
				<div class="comment-author">
					<?php echo get_avatar( $comment, 48, '', '', array( 'class' => 'rounded-circle' ) ); ?>
				</div>
				<div>
					<b class="fn"><?php comment_author_link( $comment ); ?></b>
					<div class="comment-metadata text-muted small">
						<time datetime="<?php comment_time( 'c' ); ?>">
							<?php echo esc_html( get_comment_date( '', $comment ) ); ?> <?php esc_html_e( 'at', 'garage-theme' ); ?> <?php echo esc_html( get_comment_time( '', false, false, $comment ) ); ?>
						</time>
					</div>
				</div>
			</footer>

			<div class="comment-content mb-2">
				<?php if ( '0' === $comment->comment_approved ) : ?>
					<p class="comment-awaiting-moderation text-muted fst-italic"><?php esc_html_e( 'Your comment is awaiting moderation.', 'garage-theme' ); ?></p>
				<?php endif; ?>
				<?php comment_text(); ?>
			</div>

			<div class="reply">
				<?php
				comment_reply_link(
					array_merge(
						$args,
						array(
							'add_below' => 'div-comment',
							'depth'     => $depth,
							'max_depth' => $args['max_depth'],
							'before'    => '<span class="small">',
							'after'     => '</span>',
						)
					)
				);
				?>
			</div>
		</article>
	<?php
}
