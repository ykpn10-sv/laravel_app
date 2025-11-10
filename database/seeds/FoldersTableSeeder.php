<?php


use carbon\carbon; //extends =  継承
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// seederはテストデータを入れるための仕組み
class FoldersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = DB::table('users')->first();
        // $titles は プライベートと仕事と旅行の配列である
        $titles = ['プライベート', '仕事', '旅行'];

        // 繰り返します. $titlesの配列を一行ずつ取り出し
        foreach ($titles as $title) {

            DB::table('folders')->insert([
                'title' => $title,
                'user_id' => $user->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),

                // ターミナルでphp artisan db:seedコマンド
                // Database seeding completed successfully　と返ってきたら成功

            ]);


        }
    }
}
