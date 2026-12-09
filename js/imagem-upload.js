document.querySelectorAll('[data-upload-imagem]').forEach(function (campo) {
    var input = campo.querySelector('.input-imagem');
    var status = campo.querySelector('.status-imagem');
    var previa = campo.querySelector('.previa-imagem');
    var urlImagem = '';

    input.addEventListener('change', function () {
        var arquivo = input.files.length ? input.files[0] : null;
        if (urlImagem) {
            URL.revokeObjectURL(urlImagem);
            urlImagem = '';
        }

        if (!arquivo) {
            status.textContent = 'Nenhuma imagem escolhida';
            previa.hidden = true;
            previa.removeAttribute('src');
            return;
        }

        status.textContent = 'Selecionada: ' + arquivo.name;
        if (arquivo.type.indexOf('image/') !== 0) {
            previa.hidden = true;
            previa.removeAttribute('src');
            return;
        }

        urlImagem = URL.createObjectURL(arquivo);
        previa.src = urlImagem;
        previa.hidden = false;
    });
});
