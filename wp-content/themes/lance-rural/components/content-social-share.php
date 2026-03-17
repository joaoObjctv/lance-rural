<?php
    $title = $args['titulo'];
    $slug = $args['slug'];
?>

<div class="socialShare">
    <p>Compartilhar:</p>

    <div class="socialShare__media">
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?=$slug?>" targe="_blank">
            <img src="<?= get_template_directory_uri() . '/assets/img/icones/FacebookLogo.png' ?>" alt="Ícone da rede social facebook">
        </a>
        <a href="https://twitter.com/intent/tweet?url=<?=$slug?>" targe="_blank">
            <img src="<?= get_template_directory_uri() . '/assets/img/icones/XLogo.png' ?>" alt="Ícone da rede social X">
        </a>
        <a href="https://t.me/share/url?url=<?=$slug?>" targe="_blank">
            <img src="<?= get_template_directory_uri() . '/assets/img/icones/TelegramLogo.png' ?>" alt="Ícone da rede social Telegram">
        </a>
        <a href="https://api.whatsapp.com/send?text=<?=$slug?>" targe="_blank">
            <img src="<?= get_template_directory_uri() . '/assets/img/icones/WhatsappLogo.png' ?>" alt="Ícone da rede social WhatsApp">
        </a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?=$slug?>" targe="_blank">
            <img src="<?= get_template_directory_uri() . '/assets/img/icones/LinkedinLogo.png' ?>" alt="Ícone da rede social LinkedIn">
        </a>
        <a href="mailto:?subject=<?=$title?>&body=Confira:%20<?=$slug?>" targe="_blank">
            <img src="<?= get_template_directory_uri() . '/assets/img/icones/Envelope.png' ?>" alt="Ícone de e-mail">
        </a>
    </div>
</div>