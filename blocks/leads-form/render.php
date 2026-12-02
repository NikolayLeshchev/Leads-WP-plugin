<?php
$title  = $attributes['title'] ?? '';
$button = $attributes['buttonText'] ?? 'Отправить';
$extra  = array(
	'data-url'   => rest_url( 'leads/v1/leads' ),
	'data-nonce' => wp_create_nonce( 'wp_rest' ),  
);
?>
<div <?php echo get_block_wrapper_attributes( $extra ); ?>>
	<h3> <?php echo esc_html( $title ); ?></h3>
	<form class="leads-form">
        <input required minlength="2" maxlength="30" type="text" class="name" placeholder="Ваше имя">
        <input required type="email" class="email" placeholder="Ваш email">
        <button class="submit"><?php echo esc_html( $button ); ?></button>
    </form>    
	<p class="leads-form__message" role="status"></p>
</div>