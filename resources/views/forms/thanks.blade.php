<!DOCTYPE html>
<html>
    <head>
        <mata charset="UTF-8">
        <title>thanks.php</title>
    </head>
    <body>
        <h1>ありがとうございます。</h1>
        <p><h3>以下の内容でお問い合わせを受け付けました。</h3></p>
        <table border="1">  
            <tr>
                <td><label for="onamae">名前</label></td>
                <td>{{ $form['onamae'] }}</td>
            </tr>
            <tr>
                <td><label for="mail_address">メールアドレス</label></td>
                <td>{{ $form['mail_address'] }}</td>
            </tr>
            <tr>
                <td><label for="sex">性別</label></td>
                <td>{{ $form['sex'] }}</td>
            </tr>
            <tr>
                <td><label for="cates">お問い合わせカテゴリ<br/>（複数選択可）</label></td>
                <td>{{ $form['cates'] }}</td>
            </tr>
            <tr>
                <td><label for="erea">お住まいエリア</lavel></td>
                <td>{{ $form['pref'] }}</td>
            </tr>
            <tr>
                <td><lavel for="message">メッセージ</lavel></td>
                <td>{{ $form['message'] }}</td>
            </tr>
            <tr>
                <td><label for="upload_image">画像アップロード</label></td>
                <td>
                    {{ $form['path'] }}
                </td>
            </tr>
        </table>
        <a href="/forms">戻る</a>
    </body>
</html>

