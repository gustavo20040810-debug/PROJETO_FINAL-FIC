// assets/js/transicao.js
// Transição de tela: uma "cortina de brasa" cobre a página ao clicar em um link ou enviar um formulário.
// Ao carregar a nova página, a cortina sobe e revela o conteúdo (essa parte é feita só com CSS).
(function () {
    var cortina = document.querySelector('.transicao');
    if (!cortina) { return; }

    // Respeita quem prefere menos animação
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }

    var DURACAO = 450;      // ms, igual ao tempo da animação "cobrir" no CSS
    var navegando = false;

    function cobrirEIr(acao) {
        if (navegando) { return; }
        navegando = true;
        cortina.classList.add('cobrir');
        setTimeout(acao, DURACAO);
    }

    // Links internos
    document.addEventListener('click', function (ev) {
        var link = ev.target.closest('a');
        if (!link) { return; }
        var href = link.getAttribute('href');
        var interno = href && href.charAt(0) !== '#' && link.origin === window.location.origin;
        var abreNovaAba = link.target === '_blank' || ev.ctrlKey || ev.metaKey || ev.shiftKey || ev.button !== 0;
        if (!interno || abreNovaAba || link.hasAttribute('download') || link.protocol.indexOf('http') !== 0) { return; }

        ev.preventDefault();
        cobrirEIr(function () { window.location.href = link.href; });
    });

    // Formulários (cadastrar, editar, excluir, filtros)
    document.addEventListener('submit', function (ev) {
        var form = ev.target;
        if (ev.defaultPrevented || form.dataset.semTransicao !== undefined) { return; }
        ev.preventDefault();
        cobrirEIr(function () { form.submit(); });
    });

    // Botão "voltar" do navegador: tira a cortina que ficou na tela
    window.addEventListener('pageshow', function (ev) {
        if (ev.persisted) {
            navegando = false;
            cortina.classList.remove('cobrir');
        }
    });
})();
