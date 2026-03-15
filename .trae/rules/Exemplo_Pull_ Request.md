# Implementação de Endpoint para Listagem de Campos de Formulário por Subtema

## O que Foi Implementado
Implementação do endpoint para **listar campos de formulário associados ao subtema** conforme requisito **CS-240**, permitindo que o sistema retorne todos os campos aplicáveis (**gerais + personalizados**) para construção dinâmica de formulários na abertura de chamados.

---

## Principais Alterações

### 1. Endpoint de Campos de Formulário
- **Rota**: `GET /api/v1/formularios/subtemas/{subtema_id}/campos`
- **Autenticação**: Protegida por middleware `auth:sanctum`
- **Funcionalidade**: Retorna campos gerais e personalizados do subtema selecionado

### 2. Arquitetura Implementada
- **DTOs**: `CampoFormularioDto`, `ListarCamposFormularioInputDto`, `ListarCamposFormularioOutputDto`
- **Resource**: `CampoFormularioResource` com formatação da API
- **Service**: `CampoFormularioService` com lógica de combinação de campos
- **Repository**: `CampoFormularioRepository` com consultas otimizadas
- **Controller**: `CampoFormularioController` com método `listarCamposPorSubtema`
- **Interface**: Contratos para desacoplamento e testabilidade

### 3. Informações Retornadas
- **Campos Gerais**: Obrigatórios para todos os subtemas (`es_subtema = null`)
- **Campos Personalizados**: Específicos do subtema selecionado
- **Estrutura por Campo**:
  - `idCampo`: Identificador único do campo
  - `nomeCampo`: Rótulo apresentado ao usuário
  - `tipoCampo`: Tipo (`text`, `select`, `radio`, `checkbox`, etc.)
  - `obrigatorio`: Se o campo é obrigatório (booleano)
  - `valores`: Array de opções para campos de seleção
  - `ordem`: Posição dentro do formulário

### 4. Regras de Negócio
- **Autenticação**: Apenas usuários logados podem acessar
- **Ativos**: Apenas campos e subtemas ativos são consultados
- **Ordenação**: Campos ordenados por `in_ordem` (gerais + personalizados)
- **Validação**: Subtema deve existir e estar ativo
- **Flexibilidade**: Suporte a diferentes tipos de campos (`text`, `select`, `radio`, `checkbox`, etc.)

---

## Benefícios
- **Frontend**: Permite renderização dinâmica de formulários
- **Usuários**: Interface adaptável conforme tipo de demanda
- **Sistema**: Coleta de dados específicos por subtema
- **Manutenção**: Fácil adição de novos tipos de campos
- **Performance**: Consultas otimizadas com ordenação no banco

---

## Melhorias Implementadas
- **Tratamento de Exceções**: Captura específica de `ValidationException`, `ModelNotFoundException`
- **Logs Detalhados**: Auditoria completa de erros e acessos
- **Testes Abrangentes**: Cobertura unitária e de integração
- **Padrões PSR-12**: Código 100% conforme com boas práticas
- **Documentação Completa**: Docblocks em todas as classes e métodos

---

## Status da Implementação
- **Status**: ✅ Implementado e testado
- **Compatibilidade**: ✅ 100% compatível com padrões do projeto
- **Segurança**: ✅ Endpoint protegido por autenticação
- **Validação**: ✅ Apenas subtemas ativos são consultados
- **Testes**: ✅ Cobertura completa (unitários + integração)
- **Performance**: ✅ Consultas otimizadas com ordenação no banco

---


## Responsável pelos testes das alterações: @Edinea555
Link da task no Jira: https://rhresponde.atlassian.net/browse/CS-XXX
