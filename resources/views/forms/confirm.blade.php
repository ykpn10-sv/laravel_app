<!DOCTYPE html>
<html>
    <head>
        <mata charset="UTF-8">
        <title>confirm.php</title>
    </head>
    <body>
        <form action="{{ route('forms.thanks') }}" method="post" enctype="multipart/form-data"> 
             @csrf
            <input type="hidden" name="onamae" value="{{ $form['onamae'] }}">
            <input type="hidden" name="mail_address" value="{{ $form['mail_address'] }}">
            <input type="hidden" name="sex" value="{{ $form['sex'] }}">
            <input type="hidden" name="pref" value="{{ $form['pref'] }}">
            <input type="hidden" name="cates" value="{{ $form['cates'] }}">
            <input type="hidden" name="message" value="{{ $form['message'] }}">
            <input type="hidden" name="saved_image" value="{{ $form['path'] }}"> 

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
                    <td>{{ $form['sex'] }} </td>
                </tr>
                <tr>
                    <td><label for="cates">お問い合わせカテゴリ<br/>（複数選択可）</label></td>
                    <td>{{ $form['cates'] }}</tb>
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
                <tr>
                    <th colspan="2"><button type="submit">送信</button></th>
                </tr>
            </table>
        </form>
    </body>
</html>

