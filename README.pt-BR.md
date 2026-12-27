<p align="center">
  <a href="README.md">English</a>　·　<a href="README.ru.md">Русский</a>　·　<a href="README.pt-BR.md">Português (Brasil)</a>
</p>

[![XI Novels · XI Platform 1.0.0 · WordPress](docs/media/xi-platform/cover.jpg)](https://github.com/rurumiru/wordpress-novel-themes/releases/tag/xi-platform-v1.0.0)

<p align="center">
  <strong><a href="https://github.com/rurumiru/wordpress-novel-themes/releases/download/xi-platform-v1.0.0/xi-platform.zip">↓ Baixar plugin · ZIP</a></strong>　 · 　<a href="https://wp.xi.community/?lang=pt">Ver demonstração ↗</a>　 · 　<a href="docs/install.pt-BR.md">Instalação</a>　 · 　<a href="https://rurumiru.github.io/wordpress-novel-themes/pt-BR.html#gallery">Capturas de tela</a>　 · 　<a href="https://github.com/rurumiru/wordpress-novel-themes/releases/tag/xi-platform-v1.0.0">Notas da versão</a>
</p>

# Publique histórias em capítulos no WordPress

O XI Platform reúne leitores, autores e tradutores em um site XI Novels. Publique capítulos no estúdio, retome a leitura em outro dispositivo e gerencie a biblioteca em um só painel.

**Um único arquivo ZIP.** O XI Platform 1.0.0 inclui o tema XI Community Library (`xin-v2` 3.1.0-beta.7) e quatro módulos. O WordPress mantém o tema e o plugin ativos separadamente.

**WordPress 6.4+**　 · 　**PHP 8.0+**　 · 　mbstring　 · 　Tailwind CSS 4　 · 　[GPL-2.0+](LICENSE)

## Instalação

1. Faça um backup. Envie [**xi-platform.zip**](https://github.com/rurumiru/wordpress-novel-themes/releases/download/xi-platform-v1.0.0/xi-platform.zip) sem descompactar em Plugins → Adicionar plugin → Enviar plugin e ative o XI Platform.
2. Abra XI Platform e, se solicitado, instale o tema incluído. A pasta xin-v2 existente será preservada.
3. Em um site novo, abra Diagnóstico → Configurar páginas e menus. Para importar o acervo de demonstração, habilite o PHP GD.

> **Já usa o XI Novels?** Se algum plugin XI antigo estiver ativo, escolha Módulos → Usar módulos integrados. Confira a biblioteca e arquive as cópias antigas. Em um catálogo existente, pule a configuração de páginas e a importação de exemplo.

[Guia de instalação →](docs/install.pt-BR.md)　 · 　[Central de ajuda](https://wp.xi.community/help/?lang=pt)　 · 　[Compilar o código](tools/constellation/README.md#xi-platform)

## Por dentro do plugin

| Estúdio de escrita | Editor de capítulos |
| :--- | :--- |
| [![Estúdio de escrita](docs/media/xi-platform/studio.jpg)](docs/media/xi-platform/studio.jpg) | [![Editor de capítulos](docs/media/xi-platform/editor.jpg)](docs/media/xi-platform/editor.jpg) |
| Busque projetos e filtre rascunhos ou publicações agendadas. Abra uma obra para editar a capa, a sinopse, o glossário e os capítulos. | Escreva no TinyMCE ou em HTML, visualize o capítulo e recupere uma versão anterior. Use o modo foco, o tema escuro e a importação ou exportação de TXT. |

| Perfil do leitor | Painel do WordPress |
| :--- | :--- |
| [![Perfil do leitor](docs/media/xi-platform/reader-profile.jpg)](docs/media/xi-platform/reader-profile.jpg) | [![Painel do WordPress](docs/media/xi-platform/admin.jpg)](docs/media/xi-platform/admin.jpg) |
| Escolha um avatar e uma capa, fixe uma obra e retome o último capítulo. Só o titular do perfil vê o histórico, as estantes e a sequência de dias de leitura. | Ative módulos, verifique links, encontre obras sem capa e ajuste o catálogo e o leitor. Administradores também podem abrir /manage/ no site. |

<details>
<summary><strong>Mais detalhes</strong> · Gestão pelo site / Modo foco / No celular</summary>

Acesse os pedidos de autoria e a moderação na mesma página usada para configurar a plataforma.

[![Gestão pelo site](docs/media/xi-platform/dashboard.jpg)](docs/media/xi-platform/dashboard.jpg)

| Configurações do site | Modo foco |
| :--- | :--- |
| [![Configurações do site](docs/media/xi-platform/settings.jpg)](docs/media/xi-platform/settings.jpg) | [![Modo foco](docs/media/xi-platform/focus.jpg)](docs/media/xi-platform/focus.jpg) |

<p align="center">
  <a href="docs/media/xi-platform/admin-mobile.jpg"><img width="245" src="docs/media/xi-platform/admin-mobile.jpg" alt="Painel do WordPress"></a>
  　<a href="docs/media/xi-platform/editor-mobile.jpg"><img width="245" src="docs/media/xi-platform/editor-mobile.jpg" alt="Editor de capítulos"></a>
</p>

A galeria usa perfis de teste. O acesso às ferramentas de publicação e moderação na demonstração depende das permissões da conta.

</details>

## Conheça o XI Novels

[**15 obras · 65 capítulos · 13 gêneros**](https://wp.xi.community/?lang=pt)　 · 　[Ver todas as telas ↗](https://rurumiru.github.io/wordpress-novel-themes/pt-BR.html)

[![XI Novels · 15 obras · 65 capítulos · 13 gêneros](docs/media/platform/home-pt.jpg)](https://wp.xi.community/?lang=pt)

<details>
<summary>História ilustrada do XI Novels</summary>

A primeira beta pública saiu em 15 de agosto de 2026, e o XI Novels 3 em 13 de outubro. Nesse intervalo foram 26 versões com tag, e o visual foi refeito quatro vezes.

<table>
<tr>
<td width="44%" valign="top">

**0.0.1-beta** · 15 de agosto

A primeira beta pública, ainda com o nome XI Novels. Esquema escuro por padrão com destaque rosa, e Bootstrap 5.3.3 incluído no tema e recolorido por tokens HSL. A página inicial era montada com doze blocos independentes: uma fileira de ícones de seções, "Em alta" e uma faixa de contadores. O leitor abria em tela cheia, sem o cabeçalho e o rodapé do site.

Desde o primeiro dia: nenhuma requisição externa, estúdio do autor fora do `/wp-admin`, russo e inglês.

</td>
<td width="56%"><img src="docs/media/history/home-0.0.1.jpg" alt="Página inicial, 0.0.1"></td>
</tr>
<tr>
<td valign="top">

**0.0.8 – 0.0.9** · 16 de agosto

Login, cadastro e recuperação de senha passaram para uma página do próprio site. O carmim deu lugar ao papel branco e ao grafite, os botões deixaram de ser bolhas e a coluna do site ficou mais estreita, com 1160 px. Os moderadores ganharam um painel de controle no próprio site: usuários, funções, fila de revisão, títulos e configurações.

</td>
<td><img src="docs/media/history/home-0.0.9.jpg" alt="Página inicial, 0.0.9"></td>
</tr>
<tr>
<td colspan="2" valign="top">

**0.1 – 0.8** · 18 a 30 de agosto

Duas semanas dedicadas a recursos: exportação em EPUB e FB2, sequências de leitura e conquistas, coautores, capítulos pagos via WooCommerce, discussões como módulo separado e um plugin de importação de capítulos de .docx e Google Docs. O TinyMCE foi substituído por um editor de capítulos do próprio tema: cerca de 600 linhas, sem npm, e o texto colado do Word ou do Google Docs chega limpo. Glossário do tradutor, o editor visual XI Studio com pré-visualização ao vivo e português do Brasil. Ferramentas de parágrafo e leitura em voz alta, enviadas por HeavenlyCatCodes num pull request. O cantinho do leitor, uma página própria de ranking e o gerenciamento de títulos em massa.

A 0.8.0 trouxe uma seção de quadrinhos. O formato é um campo do título, e não um segundo tipo de post, por isso catálogo, ranking e estúdio continuaram compartilhados. Também chegaram o envio de páginas para armazenamento compatível com S3 e o novo nome do tema, XIN-Com.

</td>
</tr>
<tr>
<td valign="top">

**0.9.0** · 9 de setembro

O visual foi refeito a partir do livro: papel quente, tinta e um único destaque vermelho de carimbo, títulos com serifa, linhas finas no lugar de sombras. A fileira de ícones e a faixa de contadores ficaram desligadas por padrão; brilhos e gradientes saíram.

Teste de carga: um ambiente com 400 títulos e 14.000 capítulos. Um título com 4.000 capítulos abre em meio segundo com o cache frio.

</td>
<td><img src="docs/media/history/home-0.9.0.jpg" alt="Página inicial, 0.9.0"></td>
</tr>
<tr>
<td valign="top">

**2.0.0** · 12 de setembro

Um segundo tema, o XIN-V2, escrito do zero para bibliotecas grandes e sem framework CSS. Trouxe rolagem infinita no leitor, leitura em voz alta, marcadores e citações por parágrafo, Web Push para novos capítulos e publicação agendada. Junto com ele saíram dois plugins: XIN Turbo (velocidade) e XIN Setup (configuração do site). Os dois temas compartilham o modelo de dados `_xin_*`.

</td>
<td><img src="docs/media/history/home-2.0.0.jpg" alt="Página inicial, 2.0.0"></td>
</tr>
<tr>
<td valign="top">

**3.0** · 12 e 13 de outubro

O XI Novels 3, com o XIN-V2 como tema principal. Novo logotipo e navegação em dois níveis, página inicial editorial com carrossel ilustrado, catálogo em que a capa vem primeiro e página do título com avaliação pessoal de 1 a 5. O leitor voltou a mostrar um capítulo por página. Toda a interface usa Manrope, e as discussões mostram as funções.

A 3.0.1 trouxe uma demonstração ilustrada; a 3.0.3 refez o ranking e revisou as traduções para inglês e português do Brasil, com 683 entradas cada.

</td>
<td><img src="screenshots/xin-v2-3/home-light.jpg" alt="Página inicial, 3.0"></td>
</tr>
</table>

**O leitor, antes e agora**

| 0.0.1 · agosto | 3.0 · outubro |
|---|---|
| ![Leitor, 0.0.1](docs/media/history/reader-0.0.1.jpg) | ![Leitor, 3.0](screenshots/xin-v2-3/reader-desktop.jpg) |

</details>

---

[Alterações](CHANGELOG.md)　 · 　[Testes da versão](docs/xi-platform-checks.md)　 · 　[Versões anteriores](https://github.com/rurumiru/wordpress-novel-themes/releases)　 · 　[GitHub Issues](https://github.com/rurumiru/wordpress-novel-themes/issues)　 · 　[GPL](LICENSE)
