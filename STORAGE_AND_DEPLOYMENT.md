# Guia Passo-a-Passo: Como subir o seu site 🚀

Siga estes passos exatamente como estão aqui e o seu site vai funcionar!

## 1. O que enviar para o Servidor (FTP)
Abra o seu programa de FTP (FileZilla) e entre na pasta **`htdocs`**. 

**Copie estes ficheiros e pastas do seu computador para DENTRO da `htdocs`**:

1.  📁 Pasta **`app`** (Arraste a pasta inteira)
2.  📁 Pasta **`assets`** (Arraste a pasta inteira)
3.  📁 Pasta **`storage`** (Arraste a pasta inteira)
4.  📁 Pasta **`sql`** (Arraste a pasta inteira)
5.  📄 **`index.php`** (Este ficheiro está dentro da pasta `public` no seu PC. Copie para fora, para a raiz da `htdocs`)
6.  📄 **`favicon.png`** (Também está na pasta `public`)
7.  � **`htaccess_VISIVEL.txt`** (Está na pasta `public`. Este é o segredo para as rotas funcionarem!)

---

## 2. O Segredo do Ficheiro Oculto (.htaccess)
Muitos sistemas "escondem" ficheiros que começam com um ponto. Por isso, criei o `htaccess_VISIVEL.txt`.

**Depois de enviar o `htaccess_VISIVEL.txt` para o servidor:**
1.  No FileZilla, clique com o **botão direito** no ficheiro `htaccess_VISIVEL.txt` que já está lá no servidor.
2.  Escolha a opção **Renomear** (Rename).
3.  Apague o nome todo e escreva exatamente isto:
    `.htaccess`
    *(Tem de ter o ponto no início e não pode ter o .txt no fim!)*

---

## 3. Dar "Permissão" ao Site (CHMOD)
O site precisa de autorização para criar a base de dados e guardar fotos de perfil.
1.  No FileZilla, clique com o **botão direito** na pasta **`storage`** (já no servidor).
2.  Escolha **Permissões do ficheiro...** (File permissions).
3.  Onde tem um número, apague e escreva: **777**
4.  Clique em OK.
5.  Faça o mesmo (777) para a pasta **`assets/img/profiles`**.
6.  ⚠️ **Importante:** Em alguns servidores pode precisar também de dar **755** à pasta **`assets/img`** para garantir acesso de escrita.

---

## 4. Como entrar no site
Agora abra o seu site no navegador.
- **Login**: `master@organize.acad`
- **Senha**: `master123`

**Pronto! O seu site está no ar.** 🎓✨
