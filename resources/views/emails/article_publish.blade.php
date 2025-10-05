<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvel article publié</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #333;
            padding: 20px;
        }
        .container {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 30px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #007bff;
        }
        .article-image {
            width: 100%;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 12px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
        }
        .footer {
            margin-top: 40px;
            font-size: 12px;
            color: #777;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">

        <div class="header">
            <h1>{{ $article->titre }}</h1>
        </div>

        <p>{{ Str::limit(strip_tags($article->contenu), 250) }}</p>

        <a href="" class="btn">Lire l'article complet</a>

        <div class="footer">
            Vous recevez cet email car vous êtes abonné à HAYBA FM.  
            <br>Pour vous désabonner, cliquez ici.
        </div>
    </div>
</body>
</html>
