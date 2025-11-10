<!DOCTYPE html>
<html>
    <head>
        <mata charset="UTF-8">
        <title>top.php</title>
    </head>
    <body>
        
        <form action="{{ route('forms.confirm') }}" method="post" enctype="multipart/form-data">
            @csrf
            <table border="1">
                <tr>    
                    <td><label for="onamae">名前</label></td>
                    <td><input type="text" id="onamae" name="onamae"></td>
                </tr>
                <tr>
                    <td><label for="mail_address">メールアドレス</label></td>
                    <td><input type="email" id="mail_address" name="mail_address"></td>
                </tr>
                <tr>
                    <td><label for="sex">性別</label></td>
                    <td><input type="radio" id="inp1" name="sex" value="man">
                        <label for="inp1">男性</label>
                        <input type="radio" id="inp2" name="sex" value="woman">
                        <label for="inp2">女性</label>
                    </td>
                </tr>
                <tr>
                    <td><label for="cates">お問い合わせカテゴリ<br/>（複数選択可）</label></td>
                    <td>
                        <input type="checkbox" id="puroduct" name="cates[]" value="製品について">
                        <label for="puroduct">製品について</label>
                        <input type="checkbox" id="service" name="cates[]" value="サービスについて">
                        <label for="service">サービスについて</label>
                        <input type="checkbox" id="recruit" name="cates[]" value="採用について">
                        <label for="recruit">採用について</label>
                        <input type="checkbox" id="other" name="cates[]" value="その他">
                        <label for="other">その他</label>
                    </tb>
                </tr>
                <tr>
                    <td><label for="area">お住まいエリア</lavel></td>
                    <td>
                        <select id="area" name="pref">
                            <option value=""></option>
                            <option value="北海道">北海道</option>
                            <option value="東北">東北</option>
                            <option value="関東">関東</option>
                            <option value="中部">中部</option>
                            <option value="近畿">近畿</option>
                            <option value="中国">中国</option>
                            <option value="四国">四国</option>
                            <option value="九州・沖縄">九州・沖縄</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><lavel for="comment">メッセージ</lavel></td>
                    <td><textarea id="comment" name="message"></textarea></td>
                </tr>
                <tr>
                    <td><label for="upload_image">画像アップロード</label></td>
                    <td><input type="file" id="upload_image" name="upload_image"></td>
                </tr>
                <tr>
                    <th colspan="2"><button type="submit">送信</button></th>
                </tr>
            </table>
        </form>
    </body>
</html>
