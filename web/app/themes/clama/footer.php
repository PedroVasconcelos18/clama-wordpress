<?php

if (! defined('ABSPATH')) {
    exit;
}

/*
 * Espelho do `Footer.tsx` do clama-frontend: mudou lá, muda aqui.
 * Tokens do app traduzidos para os do tema: clama-line = gold/20,
 * clama-line-strong = gold/40, clama-ink-mute = cream/65.
 */
$link = 'text-clama-cream/65 underline-offset-4 hover:text-clama-gold hover:underline';
$icone = 'rounded text-clama-cream/65 transition-colors hover:text-clama-gold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-clama-gold';
?>
<footer class="mt-24 border-t border-clama-gold/20 bg-clama-night px-6 pb-11 pt-11 text-center">
    <a href="<?php echo esc_url(clama_url_do_app('/')); ?>"
       class="mb-3 inline-block rounded font-serif text-[28px] leading-none text-clama-gold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-clama-gold">Clama<span class="text-white">.</span></a>

    <p class="font-sans text-[11px] uppercase tracking-[0.26em] text-clama-cream/65">Oração, justiça e ternura</p>

    <nav aria-label="Redes sociais" class="mt-4 flex justify-center gap-4">
        <a href="https://www.instagram.com/clama.me/" target="_blank" rel="noopener noreferrer" aria-label="Instagram do Clama" class="<?php echo $icone; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
        </a>
        <a href="https://www.facebook.com/profile.php?id=61589680407500" target="_blank" rel="noopener noreferrer" aria-label="Facebook do Clama" class="<?php echo $icone; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
        </a>
    </nav>

    <nav aria-label="Conteúdo" class="mt-5 flex flex-wrap justify-center gap-x-5 gap-y-2 font-sans text-[0.78rem]">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="<?php echo $link; ?>">Blog</a>
        <a href="<?php echo esc_url(clama_url_do_app('/sobre')); ?>" class="<?php echo $link; ?>">Sobre</a>
    </nav>

    <nav aria-label="Links legais" class="mt-3 flex flex-wrap justify-center gap-x-5 gap-y-2 font-sans text-[0.78rem]">
        <a href="<?php echo esc_url(clama_url_do_app('/termos')); ?>" class="<?php echo $link; ?>">Termos de Uso</a>
        <span aria-hidden="true" class="text-clama-gold/40">·</span>
        <a href="<?php echo esc_url(clama_url_do_app('/privacidade')); ?>" class="<?php echo $link; ?>">Política de Privacidade</a>
        <span aria-hidden="true" class="text-clama-gold/40">·</span>
        <a href="<?php echo esc_url(clama_url_do_app('/contato')); ?>" class="<?php echo $link; ?>">Contato</a>
    </nav>

    <p class="mx-auto mt-6 max-w-[520px] font-sans text-[0.72rem] leading-relaxed text-clama-cream/65">
        O Clama é uma plataforma de conteúdo de apoio espiritual motivacional.
        Não é uma instituição religiosa ou serviço de aconselhamento profissional.
    </p>
    <p class="mx-auto mt-3 max-w-[560px] font-sans text-[0.82rem] leading-relaxed text-clama-cream/65">
        Se você está pensando em tirar a própria vida, ligue para o CVV: <strong class="font-bold text-clama-gold">188</strong>, gratuito, 24 horas, ou converse pelo chat em cvv.org.br. Em perigo agora, ligue 192 (SAMU).
    </p>

    <p class="mt-4 font-sans text-[0.7rem] text-clama-cream/65">© <?php echo esc_html(wp_date('Y')); ?> Clama. Todos os direitos reservados.</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
