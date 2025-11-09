<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Currículos</title>
    <style>
        /* CSS inline para garantir que carregue */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            background-color: #f4f4f4;
            color: #333;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 2.5em;
        }
        h2 {
            color: #34495e;
            border-bottom: 3px solid #3498db;
            padding-bottom: 10px;
            margin: 30px 0 20px 0;
            font-size: 1.5em;
        }
        .form-section {
            margin-bottom: 30px;
            padding: 25px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            background: #fafafa;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
            font-size: 1.1em;
        }
        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="url"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 8px rgba(52, 152, 219, 0.3);
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        .dynamic-item {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            position: relative;
        }
        .btn-adicionar {
            background: #27ae60;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            transition: background 0.3s;
        }
        .btn-adicionar:hover {
            background: #219a52;
            transform: translateY(-2px);
        }
        .btn-remover {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 10px;
            transition: background 0.3s;
        }
        .btn-remover:hover {
            background: #c0392b;
        }
        .form-actions {
            text-align: center;
            margin-top: 40px;
        }
        .btn-primary {
            background: #3498db;
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            margin-right: 15px;
            transition: background 0.3s;
        }
        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: #95a5a6;
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .btn-secondary:hover {
            background: #7f8c8d;
        }
        .required::after {
            content: " *";
            color: #e74c3c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📄 Gerador de Currículo</h1>
        
        <form id="formCurriculo" action="processar.php" method="POST" enctype="multipart/form-data">
            
            <!-- Dados Pessoais -->
            <div class="form-section">
                <h2>👤 Dados Pessoais</h2>
                <div class="form-group">
                    <label for="nome" class="required">Nome Completo:</label>
                    <input type="text" id="nome" name="nome" required placeholder="Digite seu nome completo">
                </div>
                
                <div class="form-group">
                    <label for="email" class="required">E-mail:</label>
                    <input type="email" id="email" name="email" required placeholder="seu@email.com">
                </div>
                
                <div class="form-group">
                    <label for="telefone" class="required">Telefone:</label>
                    <input type="tel" id="telefone" name="telefone" required placeholder="(11) 99999-9999">
                </div>
                
                <div class="form-group">
                    <label for="endereco" class="required">Endereço:</label>
                    <input type="text" id="endereco" name="endereco" required placeholder="Rua, Número, Cidade - Estado">
                </div>
                
                <div class="form-group">
                    <label for="linkedin">LinkedIn:</label>
                    <input type="url" id="linkedin" name="linkedin" placeholder="https://linkedin.com/in/seuperfil">
                </div>
                
                <div class="form-group">
                    <label for="foto">Foto:</label>
                    <input type="file" id="foto" name="foto" accept="image/*">
                </div>
            </div>

            <!-- Objetivo -->
            <div class="form-section">
                <h2>🎯 Objetivo Profissional</h2>
                <div class="form-group">
                    <textarea id="objetivo" name="objetivo" rows="4" placeholder="Descreva seu objetivo profissional, área de atuação e metas de carreira..." required></textarea>
                </div>
            </div>

            <!-- Formação Acadêmica -->
            <div class="form-section">
                <h2>🎓 Formação Acadêmica</h2>
                <div id="formacoes">
                    <div class="dynamic-item">
                        <div class="form-group">
                            <label class="required">Curso:</label>
                            <input type="text" name="formacao[0][curso]" required placeholder="Ex: Análise e Desenvolvimento de Sistemas">
                        </div>
                        <div class="form-group">
                            <label class="required">Instituição:</label>
                            <input type="text" name="formacao[0][instituicao]" required placeholder="Ex: Universidade Federal">
                        </div>
                        <div class="form-group">
                            <label class="required">Ano de Conclusão:</label>
                            <input type="number" name="formacao[0][ano]" min="1900" max="2030" required placeholder="2024">
                        </div>
                        <div class="form-group">
                            <label class="required">Nível:</label>
                            <select name="formacao[0][nivel]" required>
                                <option value="">Selecione o nível</option>
                                <option value="Ensino Médio">Ensino Médio</option>
                                <option value="Técnico">Técnico</option>
                                <option value="Graduação">Graduação</option>
                                <option value="Pós-Graduação">Pós-Graduação</option>
                                <option value="Mestrado">Mestrado</option>
                                <option value="Doutorado">Doutorado</option>
                            </select>
                        </div>
                        <button type="button" class="btn-remover" onclick="removerFormacao(this)">🗑️ Remover</button>
                    </div>
                </div>
                <button type="button" class="btn-adicionar" onclick="adicionarFormacao()">➕ Adicionar Formação</button>
            </div>

            <!-- Experiência Profissional -->
            <div class="form-section">
                <h2>💼 Experiência Profissional</h2>
                <div id="experiencias">
                    <div class="dynamic-item">
                        <div class="form-group">
                            <label class="required">Cargo:</label>
                            <input type="text" name="experiencia[0][cargo]" required placeholder="Ex: Desenvolvedor Web">
                        </div>
                        <div class="form-group">
                            <label class="required">Empresa:</label>
                            <input type="text" name="experiencia[0][empresa]" required placeholder="Ex: Empresa XYZ">
                        </div>
                        <div class="form-group">
                            <label class="required">Período:</label>
                            <input type="text" name="experiencia[0][periodo]" required placeholder="Ex: 2020 - 2023">
                        </div>
                        <div class="form-group">
                            <label>Descrição:</label>
                            <textarea name="experiencia[0][descricao]" rows="3" placeholder="Descreva suas principais atividades e conquistas..."></textarea>
                        </div>
                        <button type="button" class="btn-remover" onclick="removerExperiencia(this)">🗑️ Remover</button>
                    </div>
                </div>
                <button type="button" class="btn-adicionar" onclick="adicionarExperiencia()">➕ Adicionar Experiência</button>
            </div>

            <!-- Habilidades -->
            <div class="form-section">
                <h2>🛠️ Habilidades</h2>
                <div id="habilidades">
                    <div class="dynamic-item">
                        <div class="form-group">
                            <label class="required">Habilidade:</label>
                            <input type="text" name="habilidade[0][nome]" required placeholder="Ex: JavaScript, Python, Photoshop">
                        </div>
                        <div class="form-group">
                            <label class="required">Nível:</label>
                            <select name="habilidade[0][nivel]" required>
                                <option value="Iniciante">Iniciante</option>
                                <option value="Intermediário">Intermediário</option>
                                <option value="Avançado">Avançado</option>
                                <option value="Especialista">Especialista</option>
                            </select>
                        </div>
                        <button type="button" class="btn-remover" onclick="removerHabilidade(this)">🗑️ Remover</button>
                    </div>
                </div>
                <button type="button" class="btn-adicionar" onclick="adicionarHabilidade()">➕ Adicionar Habilidade</button>
            </div>

            <!-- Idiomas -->
            <div class="form-section">
                <h2>🌐 Idiomas</h2>
                <div id="idiomas">
                    <div class="dynamic-item">
                        <div class="form-group">
                            <label class="required">Idioma:</label>
                            <input type="text" name="idioma[0][nome]" required placeholder="Ex: Inglês, Espanhol">
                        </div>
                        <div class="form-group">
                            <label class="required">Nível:</label>
                            <select name="idioma[0][nivel]" required>
                                <option value="Básico">Básico</option>
                                <option value="Intermediário">Intermediário</option>
                                <option value="Avançado">Avançado</option>
                                <option value="Fluente">Fluente</option>
                                <option value="Nativo">Nativo</option>
                            </select>
                        </div>
                        <button type="button" class="btn-remover" onclick="removerIdioma(this)">🗑️ Remover</button>
                    </div>
                </div>
                <button type="button" class="btn-adicionar" onclick="adicionarIdioma()">➕ Adicionar Idioma</button>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">✅ Gerar Currículo</button>
                <button type="reset" class="btn-secondary">🔄 Limpar Formulário</button>
            </div>
        </form>
    </div>

    <script>
        // JavaScript inline para garantir funcionamento
        let formacaoCount = 1;
        let experienciaCount = 1;
        let habilidadeCount = 1;
        let idiomaCount = 1;

        function adicionarFormacao() {
            const formacoesDiv = document.getElementById('formacoes');
            const novoItem = document.createElement('div');
            novoItem.className = 'dynamic-item';
            novoItem.innerHTML = `
                <div class="form-group">
                    <label class="required">Curso:</label>
                    <input type="text" name="formacao[${formacaoCount}][curso]" required placeholder="Ex: Análise e Desenvolvimento de Sistemas">
                </div>
                <div class="form-group">
                    <label class="required">Instituição:</label>
                    <input type="text" name="formacao[${formacaoCount}][instituicao]" required placeholder="Ex: Universidade Federal">
                </div>
                <div class="form-group">
                    <label class="required">Ano de Conclusão:</label>
                    <input type="number" name="formacao[${formacaoCount}][ano]" min="1900" max="2030" required placeholder="2024">
                </div>
                <div class="form-group">
                    <label class="required">Nível:</label>
                    <select name="formacao[${formacaoCount}][nivel]" required>
                        <option value="">Selecione o nível</option>
                        <option value="Ensino Médio">Ensino Médio</option>
                        <option value="Técnico">Técnico</option>
                        <option value="Graduação">Graduação</option>
                        <option value="Pós-Graduação">Pós-Graduação</option>
                        <option value="Mestrado">Mestrado</option>
                        <option value="Doutorado">Doutorado</option>
                    </select>
                </div>
                <button type="button" class="btn-remover" onclick="removerFormacao(this)">🗑️ Remover</button>
            `;
            formacoesDiv.appendChild(novoItem);
            formacaoCount++;
        }

        function removerFormacao(button) {
            const item = button.parentElement;
            if (document.querySelectorAll('#formacoes .dynamic-item').length > 1) {
                item.remove();
            } else {
                alert('É necessário ter pelo menos uma formação acadêmica.');
            }
        }

        function adicionarExperiencia() {
            const experienciasDiv = document.getElementById('experiencias');
            const novoItem = document.createElement('div');
            novoItem.className = 'dynamic-item';
            novoItem.innerHTML = `
                <div class="form-group">
                    <label class="required">Cargo:</label>
                    <input type="text" name="experiencia[${experienciaCount}][cargo]" required placeholder="Ex: Desenvolvedor Web">
                </div>
                <div class="form-group">
                    <label class="required">Empresa:</label>
                    <input type="text" name="experiencia[${experienciaCount}][empresa]" required placeholder="Ex: Empresa XYZ">
                </div>
                <div class="form-group">
                    <label class="required">Período:</label>
                    <input type="text" name="experiencia[${experienciaCount}][periodo]" required placeholder="Ex: 2020 - 2023">
                </div>
                <div class="form-group">
                    <label>Descrição:</label>
                    <textarea name="experiencia[${experienciaCount}][descricao]" rows="3" placeholder="Descreva suas principais atividades e conquistas..."></textarea>
                </div>
                <button type="button" class="btn-remover" onclick="removerExperiencia(this)">🗑️ Remover</button>
            `;
            experienciasDiv.appendChild(novoItem);
            experienciaCount++;
        }

        function removerExperiencia(button) {
            const item = button.parentElement;
            if (document.querySelectorAll('#experiencias .dynamic-item').length > 1) {
                item.remove();
            } else {
                alert('É necessário ter pelo menos uma experiência profissional.');
            }
        }

        function adicionarHabilidade() {
            const habilidadesDiv = document.getElementById('habilidades');
            const novoItem = document.createElement('div');
            novoItem.className = 'dynamic-item';
            novoItem.innerHTML = `
                <div class="form-group">
                    <label class="required">Habilidade:</label>
                    <input type="text" name="habilidade[${habilidadeCount}][nome]" required placeholder="Ex: JavaScript, Python, Photoshop">
                </div>
                <div class="form-group">
                    <label class="required">Nível:</label>
                    <select name="habilidade[${habilidadeCount}][nivel]" required>
                        <option value="Iniciante">Iniciante</option>
                        <option value="Intermediário">Intermediário</option>
                        <option value="Avançado">Avançado</option>
                        <option value="Especialista">Especialista</option>
                    </select>
                </div>
                <button type="button" class="btn-remover" onclick="removerHabilidade(this)">🗑️ Remover</button>
            `;
            habilidadesDiv.appendChild(novoItem);
            habilidadeCount++;
        }

        function removerHabilidade(button) {
            const item = button.parentElement;
            if (document.querySelectorAll('#habilidades .dynamic-item').length > 1) {
                item.remove();
            } else {
                alert('É necessário ter pelo menos uma habilidade.');
            }
        }

        function adicionarIdioma() {
            const idiomasDiv = document.getElementById('idiomas');
            const novoItem = document.createElement('div');
            novoItem.className = 'dynamic-item';
            novoItem.innerHTML = `
                <div class="form-group">
                    <label class="required">Idioma:</label>
                    <input type="text" name="idioma[${idiomaCount}][nome]" required placeholder="Ex: Inglês, Espanhol">
                </div>
                <div class="form-group">
                    <label class="required">Nível:</label>
                    <select name="idioma[${idiomaCount}][nivel]" required>
                        <option value="Básico">Básico</option>
                        <option value="Intermediário">Intermediário</option>
                        <option value="Avançado">Avançado</option>
                        <option value="Fluente">Fluente</option>
                        <option value="Nativo">Nativo</option>
                    </select>
                </div>
                <button type="button" class="btn-remover" onclick="removerIdioma(this)">🗑️ Remover</button>
            `;
            idiomasDiv.appendChild(novoItem);
            idiomaCount++;
        }

        function removerIdioma(button) {
            const item = button.parentElement;
            if (document.querySelectorAll('#idiomas .dynamic-item').length > 1) {
                item.remove();
            } else {
                alert('É necessário ter pelo menos um idioma.');
            }
        }

        // Validação do formulário
        document.getElementById('formCurriculo').addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = this.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#e74c3c';
                } else {
                    field.style.borderColor = '#ddd';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Por favor, preencha todos os campos obrigatórios marcados com *.');
            }
        });
    </script>
</body>
</html>