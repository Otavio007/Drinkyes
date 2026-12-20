# Drinkyes | Site institucional

A versão web usa React Native Web, React e Vite. Node 22.12+ ou 24. Rode `npm ci`, `npm run dev`. Para validar a publicação, rode `npm run build` e `npm run preview`.

Na Vercel, importe Otavio007/Drinkyes na raiz com a branch main. O vercel.json define o build e a saída dist. Não use public como raiz. A página é pré-renderizada e depois hidratada pelo React. A aplicação não exige PHP, banco ou variáveis de ambiente.

- src/data.js contém o WhatsApp, kits e avaliações. Adicione avaliações autorizadas com name, comment e rating (inteiro de 1 a 5). A seção fica oculta enquanto estiver vazia.
- src/App.jsx contém catálogo e avaliações. src/Quote.jsx monta o orçamento e abre o WhatsApp sem salvar dados no servidor.
- src/Home.jsx contém as seções institucionais. static/assets contém as imagens.
- O alias react-native aponta para react-native-web. Formulários HTML, navegação, imagens e SEO usam recursos do navegador. Esta é uma aplicação web, sem empacotamento Android ou iOS.

## Versão PHP anterior
Mantida separadamente em app e public. O painel, o banco e as configurações de métricas dessa versão não alimentam a página na Vercel. O arquivo Abrir-Drinkyes.cmd inicia a versão PHP anterior.



Site institucional e painel em PHP 8.2+ com PDO, GD, WebP e mbstring. Configure a raiz pública do servidor para a pasta public. A pasta app fica fora dela.

## Desenvolvimento local

Execute `php app/install.php` no terminal. A primeira execução cria o banco SQLite privado e mostra uma senha aleatória para /admin/. Guarde-a. Depois, execute `php -S localhost:8090 -t public public/router.php`.

## Hospedagem PHP com MySQL

Coloque o conteúdo de public no diretório público (por exemplo public_html) e a pasta app no diretório imediatamente acima. Crie o banco MySQL com utf8mb4 e um usuário com acesso a ele. Crie app/config.php com o seguinte conteúdo, usando as credenciais da hospedagem.

```php
<?php
return [
    'dsn' => 'mysql:host=localhost;dbname=SEU_BANCO;charset=utf8mb4',
    'user' => 'SEU_USUARIO',
    'password' => 'SUA_SENHA',
];
```

Execute o instalador pela linha de comando da hospedagem. Ative HTTPS e mod_rewrite e dê ao PHP permissão de escrita em assets. Configure WhatsApp (55 + DDD + número), domínio e fotos no painel. Os kits iniciais são ilustrativos. Quantidades e prazos específicos prevalecem sobre os gerais.

Para conectar o Google, verifique a propriedade do domínio no Search Console pelo DNS e envie /sitemap.xml. Os campos de Analytics e Ads aceitam os IDs das contas do cliente. O evento whatsapp_click indica abertura do WhatsApp. Para registrar essa ação no Ads, configure também o rótulo da conversão. Tags de medição só carregam após aceite. Faça backup do banco e de assets juntos.


Para redefinir a senha administrativa pelo terminal, execute php app/reset-password.php.
