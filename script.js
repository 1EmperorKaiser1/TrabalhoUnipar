let formacaoCount = 1;
let experienciaCount = 1;
let habilidadeCount = 1;
let idiomaCount = 1;

function adicionarFormacao() {
    const formacoesDiv = document.getElementById('formacoes');
    const novoItem = document.createElement('div');
    novoItem.className = 'formacao-item';
    novoItem.innerHTML = `
        <div class="form-group">
            <label>Curso:</label>
            <input type="text" name="formacao[${formacaoCount}][curso]" required>
        </div>
        <div class="form-group">
            <label>Instituição:</label>
            <input type="text" name="formacao[${formacaoCount}][instituicao]" required>
        </div>
        <div class="form-group">
            <label>Ano de Conclusão:</label>
            <input type="number" name="formacao[${formacaoCount}][ano]" min="1900" max="2030" required>
        </div>
        <div class="form-group">
            <label>Nível:</label>
            <select name="formacao[${formacaoCount}][nivel]" required>
                <option value="">Selecione</option>
                <option value="Ensino Médio">Ensino Médio</option>
                <option value="Técnico">Técnico</option>
                <option value="Graduação">Graduação</option>
                <option value="Pós-Graduação">Pós-Graduação</option>
                <option value="Mestrado">Mestrado</option>
                <option value="Doutorado">Doutorado</option>
            </select>
        </div>
        <button type="button" class="btn-remover" onclick="removerFormacao(this)">Remover</button>
    `;
    formacoesDiv.appendChild(novoItem);
    formacaoCount++;
}

function removerFormacao(button) {
    const item = button.parentElement;
    if (document.querySelectorAll('.formacao-item').length > 1) {
        item.remove();
    } else {
        alert('É necessário ter pelo menos uma formação acadêmica.');
    }
}

function adicionarExperiencia() {
    const experienciasDiv = document.getElementById('experiencias');
    const novoItem = document.createElement('div');
    novoItem.className = 'experiencia-item';
    novoItem.innerHTML = `
        <div class="form-group">
            <label>Cargo:</label>
            <input type="text" name="experiencia[${experienciaCount}][cargo]" required>
        </div>
        <div class="form-group">
            <label>Empresa:</label>
            <input type="text" name="experiencia[${experienciaCount}][empresa]" required>
        </div>
        <div class="form-group">
            <label>Período:</label>
            <input type="text" name="experiencia[${experienciaCount}][periodo]" placeholder="Ex: 2020 - 2023" required>
        </div>
        <div class="form-group">
            <label>Descrição:</label>
            <textarea name="experiencia[${experienciaCount}][descricao]" rows="3" placeholder="Descreva suas atividades..."></textarea>
        </div>
        <button type="button" class="btn-remover" onclick="removerExperiencia(this)">Remover</button>
    `;
    experienciasDiv.appendChild(novoItem);
    experienciaCount++;
}

function removerExperiencia(button) {
    const item = button.parentElement;
    if (document.querySelectorAll('.experiencia-item').length > 1) {
        item.remove();
    } else {
        alert('É necessário ter pelo menos uma experiência profissional.');
    }
}

function adicionarHabilidade() {
    const habilidadesDiv = document.getElementById('habilidades');
    const novoItem = document.createElement('div');
    novoItem.className = 'habilidade-item';
    novoItem.innerHTML = `
        <div class="form-group">
            <label>Habilidade:</label>
            <input type="text" name="habilidade[${habilidadeCount}][nome]" required>
        </div>
        <div class="form-group">
            <label>Nível:</label>
            <select name="habilidade[${habilidadeCount}][nivel]" required>
                <option value="Iniciante">Iniciante</option>
                <option value="Intermediário">Intermediário</option>
                <option value="Avançado">Avançado</option>
                <option value="Especialista">Especialista</option>
            </select>
        </div>
        <button type="button" class="btn-remover" onclick="removerHabilidade(this)">Remover</button>
    `;
    habilidadesDiv.appendChild(novoItem);
    habilidadeCount++;
}

function removerHabilidade(button) {
    const item = button.parentElement;
    if (document.querySelectorAll('.habilidade-item').length > 1) {
        item.remove();
    } else {
        alert('É necessário ter pelo menos uma habilidade.');
    }
}

function adicionarIdioma() {
    const idiomasDiv = document.getElementById('idiomas');
    const novoItem = document.createElement('div');
    novoItem.className = 'idioma-item';
    novoItem.innerHTML = `
        <div class="form-group">
            <label>Idioma:</label>
            <input type="text" name="idioma[${idiomaCount}][nome]" required>
        </div>
        <div class="form-group">
            <label>Nível:</label>
            <select name="idioma[${idiomaCount}][nivel]" required>
                <option value="Básico">Básico</option>
                <option value="Intermediário">Intermediário</option>
                <option value="Avançado">Avançado</option>
                <option value="Fluente">Fluente</option>
                <option value="Nativo">Nativo</option>
            </select>
        </div>
        <button type="button" class="btn-remover" onclick="removerIdioma(this)">Remover</button>
    `;
    idiomasDiv.appendChild(novoItem);
    idiomaCount++;
}

function removerIdioma(button) {
    const item = button.parentElement;
    if (document.querySelectorAll('.idioma-item').length > 1) {
        item.remove();
    } else {
        alert('É necessário ter pelo menos um idioma.');
    }
}

// Validação do formulário
$(document).ready(function() {
    $('#formCurriculo').on('submit', function(e) {
        let isValid = true;
        
        // Validação básica dos campos obrigatórios
        $(this).find('input[required], textarea[required], select[required]').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                $(this).addClass('error');
            } else {
                $(this).removeClass('error');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Por favor, preencha todos os campos obrigatórios.');
        }
    });
    
    // Estilo para campos com erro
    $('input, textarea, select').on('blur', function() {
        if ($(this).val() === '' && $(this).prop('required')) {
            $(this).addClass('error');
        } else {
            $(this).removeClass('error');
        }
    });
});