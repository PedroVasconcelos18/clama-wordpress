<?php

/**
 * Foto da autora no avatar. O arquivo é achado por `sanitize_title(display_name)`:
 * renomear o jpg ou o nome de exibição no WP faz a foto sumir em silêncio (volta a inicial).
 */

$tema = dirname(__DIR__, 2) . '/web/app/themes/clama';

test('a foto da Serena existe com o nome que o helper procura', function () use ($tema) {
    // sanitize_title('Serena Vasconcelos') === 'serena-vasconcelos' (display_name do user 2 em prod).
    expect(is_file("$tema/assets/img/autores/serena-vasconcelos.jpg"))->toBeTrue();
    expect(file_get_contents("$tema/inc/apresentacao.php"))
        ->toContain("'/assets/img/autores/' . sanitize_title(\$nome) . '.jpg'");
});

test('card e post usam a foto com fallback pra inicial', function () use ($tema) {
    foreach (['single.php', 'parts/card-post.php'] as $arquivo) {
        $src = file_get_contents("$tema/$arquivo");
        expect($src)->toContain('clama_foto_do_autor($post_id)');
        expect($src)->toContain('clama_inicial_do_autor($post_id)');
    }
});
