# XI Platform 1.0.0 · Instalação

[English](install.md) · [Русский](install.ru.md) · [Português (Brasil)](install.pt-BR.md)

[**↓ xi-platform.zip**](https://github.com/rurumiru/wordpress-novel-themes/releases/download/xi-platform-v1.0.0/xi-platform.zip)　·　[Notas da versão](https://github.com/rurumiru/wordpress-novel-themes/releases/tag/xi-platform-v1.0.0)　·　[SHA-256](https://github.com/rurumiru/wordpress-novel-themes/releases/download/xi-platform-v1.0.0/SHA256SUMS.txt)　·　[Ver demonstração](https://wp.xi.community/?lang=pt)

**Um único arquivo ZIP.** O XI Platform 1.0.0 inclui o tema XI Community Library (`xin-v2` 3.1.0-beta.7) e quatro módulos. O WordPress mantém o tema e o plugin ativos separadamente.

> Escolha xi-platform.zip na seção Assets da versão. Os arquivos Source code gerados pelo GitHub contêm o repositório e não podem ser instalados como plugin.

## Antes de instalar

Use o WordPress 6.4+ com PHP 8.0+ e mbstring. Habilite o PHP GD para as capas de exemplo e ZIP para exportar EPUB. Permita uploads acima de 6 MB. O pacote inclui as fontes e o CSS compilado, sem depender de Node.js no servidor.

Guarde cópias do banco de dados, dos envios, dos plugins e do tema ativo. Teste a atualização em um ambiente de homologação. O instalador do tema funciona em um site WordPress individual e exige permissão para instalar e trocar temas e gravar na pasta de temas.

## Instale em um site novo

1. Faça um backup. Envie xi-platform.zip sem descompactar em Plugins → Adicionar plugin → Enviar plugin e ative o XI Platform.
2. Abra XI Platform e, se solicitado, instale o tema incluído. A pasta xin-v2 existente será preservada. Escolha **Instalar e ativar tema**. Em Aparência → Temas, o nome exibido será **XI Community Library**.
3. Em um site novo, abra Diagnóstico → Configurar páginas e menus. Para importar o acervo de demonstração, habilite o PHP GD. O assistente altera a página inicial, a navegação, os links permanentes e as opções de discussão. Em **Diagnóstico**, verifique os links para entrar, acessar a biblioteca, o ranking, o estúdio e o painel.
4. Para adicionar 15 obras e 65 capítulos a uma instalação de teste vazia, clique uma vez em **Importar acervo de exemplo**. A opção aparece com o módulo de demonstração ativo, enquanto não houver obras de exemplo marcadas. Mantenha esse módulo ativo para as versões traduzidas.

[![Painel do WordPress](media/xi-platform/admin.jpg)](media/xi-platform/admin.jpg)

## Atualize uma biblioteca existente

Compare a versão do tema instalado com a do pacote. O XI Platform preserva a pasta `xin-v2` existente. Se o tema for anterior, confira suas personalizações e atualize o [ZIP do tema](https://github.com/rurumiru/wordpress-novel-themes/releases/download/v3.1.0-beta.7/xin-v2-3.1.0-beta.7.zip) em Aparência → Temas antes de continuar.

1. Faça um backup. Envie xi-platform.zip sem descompactar em Plugins → Adicionar plugin → Enviar plugin e ative o XI Platform.
2. Se algum plugin XI antigo estiver ativo, escolha Módulos → Usar módulos integrados. Confira a biblioteca e arquive as cópias antigas. Em um catálogo existente, pule a configuração de páginas e a importação de exemplo.
3. A migração desativa as cópias independentes e habilita os módulos incluídos. Só aparecem na confirmação as cópias ativas. Compare as quantidades de obras e capítulos, abra um capítulo salvo e teste as estantes antes de mover as pastas antigas para fora do diretório público. Mantenha ativos apenas os módulos integrados.

| Por dentro do plugin | Versões anteriores |
| --- | --- |
| XI Shelves | `xi-shelves` |
| XI Editorial | `xi-editorial` |
| XI Demo Content | `xi-demo-content` |
| XIN Setup | `xin-setup` |

Para reverter, desative o XI Platform e restaure as pastas e a seleção anterior de plugins. Volte ao tema anterior separadamente, se necessário. Se executou o assistente ou a importação, recupere o backup correspondente para desfazer essas alterações.

## Teste o primeiro capítulo

Como autor, abra `/cabinet/`, crie o rascunho de uma obra, adicione um capítulo e salve. Abra o capítulo, altere um parágrafo e procure a versão anterior em **Histórico do texto**. O recurso depende das revisões do WordPress. A cópia do navegador é temporária e fica na mesma aba. Salve um rascunho para continuar em outro dispositivo.

Como leitor, abra um capítulo publicado, adicione a obra a uma estante e volte a `/library/`. Confira o perfil em `/cabinet/?view=profile`. Administradores podem usar `/manage/` ou **XI Platform** no painel do WordPress.

| Editor de capítulos | Perfil do leitor |
| --- | --- |
| [![Editor de capítulos](media/xi-platform/editor.jpg)](media/xi-platform/editor.jpg) | [![Perfil do leitor](media/xi-platform/reader-profile.jpg)](media/xi-platform/reader-profile.jpg) |

## Resolução de problemas

**Capítulo com erro 404** · Verifique o status e a obra à qual ele pertence e salve Configurações → Links permanentes. No Apache, confira o rewrite e o .htaccess. No Nginx, verifique a regra no bloco location do site.

```nginx
try_files $uri $uri/ /index.php?$args;
```

**Idioma incorreto ou página desatualizada** · Limpe o cache. Exclua as páginas pessoais e as sessões autenticadas. Para visitantes, varie o cache por `xv_lang` e preserve `?lang=ru|en|pt`. O conteúdo enviado pelos usuários mantém o idioma original.

**Publicação agendada ou paga** · Confira o fuso horário do site e o WP-Cron. O preço do capítulo e o nome da moeda não processam pagamentos. Configure a integração de pagamento separadamente.

---

[← XI Platform](../README.pt-BR.md)　·　[Testes da versão](xi-platform-checks.md)　·　[Compilar o código](../tools/constellation/README.md#xi-platform)　·　[GitHub Issues](https://github.com/rurumiru/wordpress-novel-themes/issues)
