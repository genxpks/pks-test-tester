<?php

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Favorite;
use App\Models\Song;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $passwordHash = Hash::make('password');

        $users = [
            ['id' => 1, 'name' => 'Admin', 'username' => 'admin', 'email' => 'email@email.com', 'role' => 'admin', 'password' => $passwordHash],
            ['id' => 2, 'name' => 'Super Admin', 'username' => 'superadmin', 'email' => 'admin2@pkstech.com.vn', 'role' => 'admin', 'password' => $passwordHash],
            ['id' => 3, 'name' => 'John', 'username' => 'John', 'email' => 'john@email.com', 'role' => 'user', 'password' => $passwordHash],
            ['id' => 4, 'name' => 'Minh Anh', 'username' => 'minhanh', 'email' => 'minhanh@email.com', 'role' => 'user', 'password' => $passwordHash],
            ['id' => 5, 'name' => 'Hoang Nam', 'username' => 'hoangnam', 'email' => 'hoangnam@email.com', 'role' => 'user', 'password' => $passwordHash],
            ['id' => 6, 'name' => 'Linh Chi', 'username' => 'linhchi', 'email' => 'linhchi@email.com', 'role' => 'user', 'password' => $passwordHash],
            ['id' => 7, 'name' => 'Quoc Bao', 'username' => 'quocbao', 'email' => 'quocbao@email.com', 'role' => 'user', 'password' => $passwordHash],
            ['id' => 8, 'name' => 'Thu Trang', 'username' => 'thutrang', 'email' => 'thutrang@email.com', 'role' => 'user', 'password' => $passwordHash],
            ['id' => 9, 'name' => 'Duc Manh', 'username' => 'ducmanh', 'email' => 'ducmanh@email.com', 'role' => 'user', 'password' => $passwordHash],
            ['id' => 10, 'name' => 'Khanh Vy', 'username' => 'khanhvy', 'email' => 'khanhvy@email.com', 'role' => 'user', 'password' => $passwordHash],
        ];
        foreach ($users as $u) {
            User::create($u);
        }

        $categories = [
            ['id' => 1, 'category' => 'Pop', 'disabled' => false],
            ['id' => 2, 'category' => 'Country', 'disabled' => false],
            ['id' => 3, 'category' => 'R&B', 'disabled' => false],
            ['id' => 4, 'category' => 'Dance', 'disabled' => false],
            ['id' => 5, 'category' => 'Rock', 'disabled' => false],
            ['id' => 6, 'category' => 'Jazz', 'disabled' => false],
            ['id' => 7, 'category' => 'Lo-fi', 'disabled' => true],
            ['id' => 8, 'category' => 'Indie', 'disabled' => false],
            ['id' => 9, 'category' => 'V-Pop', 'disabled' => false],
            ['id' => 10, 'category' => 'Ballad Việt', 'disabled' => false],
            ['id' => 11, 'category' => 'Rap Việt', 'disabled' => false],
            ['id' => 12, 'category' => 'Bolero / Trữ Tình', 'disabled' => false],
            ['id' => 13, 'category' => 'K-Pop', 'disabled' => false],
            ['id' => 14, 'category' => 'J-Pop', 'disabled' => false],
            ['id' => 15, 'category' => 'Acoustic', 'disabled' => false],
            ['id' => 16, 'category' => 'EDM', 'disabled' => false],
        ];
        foreach ($categories as $c) {
            Category::create($c);
        }

        $artists = [
            ['id' => 1, 'name' => 'Diamond', 'bio' => 'East African Bongo Flava recording artist and performer.', 'user_id' => 1, 'image' => 'uploads/Diamond-Platnumz-press-2021-bb11-2021-billboard-1548-1628187990.jpg'],
            ['id' => 2, 'name' => 'Ed sheeran', 'bio' => 'English singer-songwriter known for acoustic pop and folk ballads.', 'user_id' => 1, 'image' => 'uploads/791a047636136702e25ba1096b11cfe7.jpg'],
            ['id' => 3, 'name' => 'alicia keyz', 'bio' => 'Grammy-winning R&B and soul pianist, vocalist, and composer.', 'user_id' => 1, 'image' => 'uploads/Billy-Joe-Armstrong.jpg'],
            ['id' => 4, 'name' => 'Nova Pulse', 'bio' => 'Electronic synth-pop producer blending retro 80s melodies with modern beats.', 'user_id' => 1, 'image' => 'uploads/artist_nova.jpg'],
            ['id' => 5, 'name' => 'Kael Vance', 'bio' => 'Alternative rock guitarist and vocalist from Seattle.', 'user_id' => 1, 'image' => 'uploads/artist_kael.jpg'],
            ['id' => 6, 'name' => 'Luna Reyes', 'bio' => 'Smooth jazz saxophonist and late-night vocalist.', 'user_id' => 1, 'image' => 'uploads/artist_luna.jpg'],
            ['id' => 7, 'name' => 'Orion Reed', 'bio' => 'Acoustic country storyteller and multi-instrumentalist.', 'user_id' => 1, 'image' => 'uploads/artist_orion.jpg'],
            ['id' => 8, 'name' => 'Aria Chen', 'bio' => 'Indie dream-pop singer-songwriter with atmospheric soundscapes.', 'user_id' => 1, 'image' => 'uploads/artist_aria.jpg'],
            ['id' => 9, 'name' => 'Echo Drift', 'bio' => 'Ambient and lo-fi beatmaker crafting chill study instrumentals.', 'user_id' => 1, 'image' => 'uploads/artist_echo.jpg'],
            ['id' => 10, 'name' => 'Zenith Wave', 'bio' => 'High-energy EDM and dance-floor remix collective.', 'user_id' => 1, 'image' => 'uploads/artist_zenith.jpg'],
            ['id' => 11, 'name' => 'Milo Brooks', 'bio' => 'Contemporary R&B crooner with soulful harmonies.', 'user_id' => 1, 'image' => 'uploads/artist_milo.jpg'],
            ['id' => 12, 'name' => 'Soren Lind', 'bio' => 'Nordic indie-folk composer and fingerstyle guitarist.', 'user_id' => 1, 'image' => 'uploads/artist_soren.jpg'],
            ['id' => 13, 'name' => 'Lyra Sol', 'bio' => 'Latin-pop and dance crossover artist.', 'user_id' => 1, 'image' => 'uploads/artist_lyra.jpg'],
            ['id' => 14, 'name' => 'Vex Mercer', 'bio' => 'Classic rock and blues revivalist.', 'user_id' => 1, 'image' => 'uploads/artist_vex.jpg'],
            ['id' => 15, 'name' => 'Ivy Lane', 'bio' => 'Minimalist jazz-pop pianist and lyricist.', 'user_id' => 1, 'image' => 'uploads/artist_ivy.jpg'],
            ['id' => 16, 'name' => 'Sơn Tùng M-TP', 'bio' => 'Ca sĩ, nhạc sĩ hàng đầu V-Pop với phong cách R&B và Pop hiện đại.', 'user_id' => 1, 'image' => 'uploads/vpop_sontung.jpg'],
            ['id' => 17, 'name' => 'Hòa Minzy', 'bio' => 'Giọng ca nội lực nổi tiếng với các bản Ballad và dân gian đương đại.', 'user_id' => 1, 'image' => 'uploads/vpop_hoaminzy.jpg'],
            ['id' => 18, 'name' => 'Đen Vâu', 'bio' => 'Rapper Việt Nam nổi bật với ca từ mộc mạc, gần gũi đời sống.', 'user_id' => 1, 'image' => 'uploads/vpop_denvau.jpg'],
            ['id' => 19, 'name' => 'Mỹ Tâm', 'bio' => 'Họa mi tóc nâu của làng nhạc Việt với nhiều bản hit Pop Ballad.', 'user_id' => 1, 'image' => 'uploads/vpop_mytam.jpg'],
            ['id' => 20, 'name' => 'Hoàng Thùy Linh', 'bio' => 'Nghệ sĩ tiên phong kết hợp âm nhạc dân gian Việt Nam và Pop/EDM.', 'user_id' => 1, 'image' => 'uploads/vpop_hoangthuylinh.jpg'],
            ['id' => 21, 'name' => 'Bích Phương', 'bio' => 'Nữ ca sĩ V-Pop với loạt hit Pop Dance bắt tai và Ballad sâu lắng.', 'user_id' => 1, 'image' => 'uploads/vpop_bichphuong.jpg'],
            ['id' => 22, 'name' => 'HIEUTHUHAI', 'bio' => 'Rapper thế hệ mới với phong cách Hip-Hop/Melodic Rap hiện đại.', 'user_id' => 1, 'image' => 'uploads/vpop_hieuthuhai.jpg'],
            ['id' => 23, 'name' => 'Phan Mạnh Quỳnh', 'bio' => 'Nhạc sĩ, ca sĩ kể chuyện qua những bản nhạc phim và Ballad Việt.', 'user_id' => 1, 'image' => 'uploads/vpop_phanmanhquynh.jpg'],
            ['id' => 24, 'name' => 'Vũ.', 'bio' => 'Hoàng tử Indie Việt với những giai điệu nhẹ nhàng, đầy hoài niệm.', 'user_id' => 1, 'image' => 'uploads/vpop_vucát.jpg'],
            ['id' => 25, 'name' => 'tlinh', 'bio' => 'Nữ nghệ sĩ Gen Z nổi bật ở dòng nhạc R&B, Hip-Hop và Rap Việt.', 'user_id' => 1, 'image' => 'uploads/vpop_tlinh.jpg'],
        ];
        foreach ($artists as $a) {
            if (!isset($a['country'])) {
                $a['country'] = match (true) {
                    $a['id'] >= 16 => 'Việt Nam',
                    $a['id'] === 1 => 'Châu Phi',
                    $a['id'] === 12 => 'Châu Âu',
                    default => 'US-UK',
                };
            }
            Artist::create($a);
        }

        $songs = [
            ['id' => 1, 'title' => 'One in a million', 'artist_id' => 1, 'category_id' => 4, 'image' => 'uploads/9464b890819e224b.jpg', 'file' => 'uploads/05.One_inna_million ft Rj Kanierra.mp3', 'views' => 13, 'slug' => 'one-in-a-million', 'featured' => false, 'lyrics' => 'You are one in a million shining bright tonight.'],
            ['id' => 2, 'title' => 'Mad over me', 'artist_id' => 1, 'category_id' => 4, 'image' => 'uploads/452771.jpg', 'file' => 'uploads/05.One_inna_million ft Rj Kanierra.mp3', 'views' => 25, 'slug' => 'mad-over-me', 'featured' => true, 'lyrics' => 'Dancing under neon lights until the morning comes.'],
            ['id' => 3, 'title' => 'baby', 'artist_id' => 2, 'category_id' => 1, 'image' => 'uploads/791a047636136702e25ba1096b11cfe7.jpg', 'file' => 'uploads/05.One_inna_million ft Rj Kanierra.mp3', 'views' => 42, 'slug' => 'baby', 'featured' => true, 'lyrics' => 'Hold me close baby through the quiet storm.'],
            ['id' => 4, 'title' => 'Soulful', 'artist_id' => 2, 'category_id' => 1, 'image' => 'uploads/pexels-photo-4654051.jpg', 'file' => 'uploads/Adele - Hello (Lyrics).mp3', 'views' => 18, 'slug' => 'soulful', 'featured' => false, 'lyrics' => 'Every chord carries a soulful memory.'],
            ['id' => 5, 'title' => 'Say something', 'artist_id' => 3, 'category_id' => 3, 'image' => 'uploads/91234813c5767cf0fdb35529f756cf74.jpg', 'file' => 'uploads/David Kushner - Daylight.mp3', 'views' => 31, 'slug' => 'say-something', 'featured' => false, 'lyrics' => 'Say something before the daylight fades away.'],
            ['id' => 6, 'title' => 'Someday', 'artist_id' => 3, 'category_id' => 2, 'image' => 'uploads/pexels-photo-3756774.jpeg', 'file' => 'uploads/Imagine Dragons - Thunder (Lyrics).mp3', 'views' => 9, 'slug' => 'someday', 'featured' => false, 'lyrics' => 'Someday we will look back and smile.'],
            ['id' => 7, 'title' => 'Everywhere is home', 'artist_id' => 2, 'category_id' => 2, 'image' => 'uploads/pexels-photo-3757004.jpeg', 'file' => 'uploads/One Republic - Secrets (Lyrics).mp3', 'views' => 14, 'slug' => 'everywhere-is-home', 'featured' => false, 'lyrics' => 'Wherever the road leads, everywhere is home.'],
            ['id' => 8, 'title' => 'She be mine', 'artist_id' => 1, 'category_id' => 3, 'image' => 'uploads/Rihanna.-Photo-W-Magazine.jpg', 'file' => 'uploads/Sean Kingston, Justin Bieber - Eenie Meenie (Lyrics).mp3', 'views' => 22, 'slug' => 'she-be-mine', 'featured' => false, 'lyrics' => 'Rhythm and blues under the city skyline.'],
            ['id' => 9, 'title' => 'Play all the way', 'artist_id' => 3, 'category_id' => 1, 'image' => 'uploads/Sarkodie.jpg', 'file' => 'uploads/Shake It Off (With Lyrics) - Taylor Swift.mp3', 'views' => 19, 'slug' => 'play-all-the-way', 'featured' => false, 'lyrics' => 'Play the melody all the way to dawn.'],
            ['id' => 10, 'title' => 'Midnight Pulse', 'artist_id' => 4, 'category_id' => 4, 'image' => 'uploads/song_midnight.jpg', 'file' => 'uploads/SoundHelix-Song-1.mp3', 'views' => 55, 'slug' => 'midnight-pulse', 'featured' => true, 'lyrics' => 'Electric pulse beating in the midnight air.'],
            ['id' => 11, 'title' => 'Horizon Line', 'artist_id' => 5, 'category_id' => 5, 'image' => 'uploads/song_horizon.jpg', 'file' => 'uploads/Linkin Park - In the End (Lyrics).mp3', 'views' => 37, 'slug' => 'horizon-line', 'featured' => true, 'lyrics' => 'Chasing the distant horizon line.'],
            ['id' => 12, 'title' => 'Neon Velvet', 'artist_id' => 4, 'category_id' => 4, 'image' => 'uploads/song_neon.jpg', 'file' => 'uploads/y2mate.com - The Weeknd  Blinding Lights Official Video.mp3', 'views' => 64, 'slug' => 'neon-velvet', 'featured' => true, 'lyrics' => 'Blinding lights reflect on neon velvet.'],
            ['id' => 13, 'title' => 'Velvet Rain', 'artist_id' => 6, 'category_id' => 6, 'image' => 'uploads/song_velvet.jpg', 'file' => 'uploads/Yiruma - River Flows in You.mp3', 'views' => 28, 'slug' => 'velvet-rain', 'featured' => false, 'lyrics' => 'Soft saxophone notes in the velvet rain.'],
            ['id' => 14, 'title' => 'Starlight Drift', 'artist_id' => 8, 'category_id' => 8, 'image' => 'uploads/song_starlight.jpg', 'file' => 'uploads/Flawed Mangoes - Killswitch Lullaby.mp3', 'views' => 41, 'slug' => 'starlight-drift', 'featured' => true, 'lyrics' => 'Drifting slowly beneath the starlight.'],
            ['id' => 15, 'title' => 'Ocean Echoes', 'artist_id' => 12, 'category_id' => 8, 'image' => 'uploads/song_ocean.jpg', 'file' => 'uploads/SoundHelix-Song-2.mp3', 'views' => 17, 'slug' => 'ocean-echoes', 'featured' => false, 'lyrics' => 'Waves whisper ocean echoes to the shore.'],
            ['id' => 16, 'title' => 'Golden Hour', 'artist_id' => 7, 'category_id' => 2, 'image' => 'uploads/song_golden.jpg', 'file' => "uploads/Vance Joy - 'Riptide' Official Video.mp3", 'views' => 33, 'slug' => 'golden-hour', 'featured' => false, 'lyrics' => 'Acoustic strings during the golden hour.'],
            ['id' => 17, 'title' => 'Crimson Sky', 'artist_id' => 14, 'category_id' => 5, 'image' => 'uploads/song_crimson.jpg', 'file' => 'uploads/SoundHelix-Song-3.mp3', 'views' => 29, 'slug' => 'crimson-sky', 'featured' => false, 'lyrics' => 'Thunder rolls across the crimson sky.'],
            ['id' => 18, 'title' => 'Faded Memories', 'artist_id' => 10, 'category_id' => 4, 'image' => 'uploads/Faded.jpg', 'file' => 'uploads/y2mate.com - Alan Walker  Faded.mp3', 'views' => 88, 'slug' => 'faded-memories', 'featured' => true, 'lyrics' => 'Where are you now when memories fade.'],
            ['id' => 19, 'title' => 'Rap Symphony', 'artist_id' => 5, 'category_id' => 5, 'image' => 'uploads/Song_Rap_God.jpg', 'file' => 'uploads/y2mate.com - Eminem  Rap God Explicit.mp3', 'views' => 76, 'slug' => 'rap-symphony', 'featured' => false, 'lyrics' => 'Fast rhymes over a heavy rock beat.'],
            ['id' => 20, 'title' => 'See You Tomorrow', 'artist_id' => 11, 'category_id' => 3, 'image' => 'uploads/01.jpg', 'file' => 'uploads/Wiz Khalifa - See You Again ft. Charlie Puth (Lyrics).mp3', 'views' => 51, 'slug' => 'see-you-tomorrow', 'featured' => false, 'lyrics' => 'It has been a long day without you my friend.'],
            ['id' => 21, 'title' => 'Coffee & Vinyl', 'artist_id' => 9, 'category_id' => 7, 'image' => 'uploads/02.jpg', 'file' => 'uploads/SoundHelix-Song-1.mp3', 'views' => 15, 'slug' => 'coffee-and-vinyl', 'featured' => false, 'lyrics' => 'Warm lo-fi crackle on a rainy morning.'],
            ['id' => 22, 'title' => 'Rainy Window', 'artist_id' => 9, 'category_id' => 7, 'image' => 'uploads/03.jpg', 'file' => 'uploads/SoundHelix-Song-2.mp3', 'views' => 12, 'slug' => 'rainy-window', 'featured' => false, 'lyrics' => 'Study beats beside the rainy window.'],
            ['id' => 23, 'title' => 'Blue Note Cafe', 'artist_id' => 15, 'category_id' => 6, 'image' => 'uploads/04.jpg', 'file' => 'uploads/Yiruma - River Flows in You.mp3', 'views' => 24, 'slug' => 'blue-note-cafe', 'featured' => false, 'lyrics' => 'Piano keys echoing inside Blue Note Cafe.'],
            ['id' => 24, 'title' => 'Solstice Dance', 'artist_id' => 13, 'category_id' => 4, 'image' => 'uploads/05.jpg', 'file' => 'uploads/SoundHelix-Song-3.mp3', 'views' => 39, 'slug' => 'solstice-dance', 'featured' => false, 'lyrics' => 'Summer solstice rhythm keeps us moving.'],
            ['id' => 25, 'title' => 'Dusty Boots', 'artist_id' => 7, 'category_id' => 2, 'image' => 'uploads/07.jpg', 'file' => 'uploads/David Kushner - Daylight.mp3', 'views' => 11, 'slug' => 'dusty-boots', 'featured' => false, 'lyrics' => 'Dusty boots on an open country highway.'],
            ['id' => 26, 'title' => 'Silver Lining', 'artist_id' => 8, 'category_id' => 8, 'image' => 'uploads/08.jpg', 'file' => 'uploads/One Republic - Secrets (Lyrics).mp3', 'views' => 27, 'slug' => 'silver-lining', 'featured' => false, 'lyrics' => 'Searching for the silver lining in the clouds.'],
            ['id' => 27, 'title' => 'Amber Glow', 'artist_id' => 15, 'category_id' => 6, 'image' => 'uploads/09.jpg', 'file' => 'uploads/Flawed Mangoes - Killswitch Lullaby.mp3', 'views' => 20, 'slug' => 'amber-glow', 'featured' => false, 'lyrics' => 'Jazz chords bathed in amber glow.'],
            ['id' => 28, 'title' => 'Midnight Pulse Remix', 'artist_id' => 10, 'category_id' => 4, 'image' => 'uploads/10.jpg', 'file' => 'uploads/SoundHelix-Song-1.mp3', 'views' => 44, 'slug' => 'midnight-pulse', 'featured' => false, 'lyrics' => 'Club remix of Midnight Pulse.'],
            ['id' => 29, 'title' => 'Timberland Road', 'artist_id' => 7, 'category_id' => 2, 'image' => 'uploads/ALang di bo.jpg', 'file' => "uploads/Vance Joy - 'Riptide' Official Video.mp3", 'views' => 16, 'slug' => 'timberland-road', 'featured' => false, 'lyrics' => 'Walking down the quiet Timberland Road.'],
            ['id' => 30, 'title' => 'Electric Dreams', 'artist_id' => 4, 'category_id' => 1, 'image' => 'uploads/Esperanza Spalding.jpg', 'file' => 'uploads/Imagine Dragons - Thunder (Lyrics).mp3', 'views' => 48, 'slug' => 'electric-dreams', 'featured' => true, 'lyrics' => 'Synthesizers painting electric dreams.'],
            ['id' => 31, 'title' => 'Glass Harbor', 'artist_id' => 12, 'category_id' => 8, 'image' => 'uploads/Protoje.jpg', 'file' => 'uploads/SoundHelix-Song-2.mp3', 'views' => 21, 'slug' => 'glass-harbor', 'featured' => false, 'lyrics' => 'Quiet boats resting at Glass Harbor.'],
            ['id' => 32, 'title' => 'Silk & Honey', 'artist_id' => 11, 'category_id' => 3, 'image' => 'uploads/adxLR3J.jpeg', 'file' => 'uploads/Adele - Hello (Lyrics).mp3', 'views' => 35, 'slug' => 'silk-and-honey', 'featured' => false, 'lyrics' => 'Smooth vocals like silk and honey.'],
            ['id' => 33, 'title' => 'Firefly Waltz', 'artist_id' => 13, 'category_id' => 1, 'image' => 'uploads/artworks-Eke4dWZTIrXCkXPW-hX2ihg-t1080x1080.jpg', 'file' => 'uploads/Shake It Off (With Lyrics) - Taylor Swift.mp3', 'views' => 30, 'slug' => 'firefly-waltz', 'featured' => false, 'lyrics' => 'Fireflies dancing in the summer waltz.'],
            ['id' => 34, 'title' => 'Iron Thunder', 'artist_id' => 14, 'category_id' => 5, 'image' => 'uploads/eminem.jpg', 'file' => 'uploads/Linkin Park - In the End (Lyrics).mp3', 'views' => 46, 'slug' => 'iron-thunder', 'featured' => false, 'lyrics' => 'Heavy drums like iron thunder.'],
            ['id' => 35, 'title' => 'Broken Echo', 'artist_id' => 8, 'category_id' => 8, 'image' => 'uploads/nonexistent_cover.jpg', 'file' => 'uploads/SoundHelix-Song-3.mp3', 'views' => 8, 'slug' => 'broken-echo', 'featured' => false, 'lyrics' => 'Echoes across an empty hall.'],
            ['id' => 36, 'title' => 'Rock & Roll #1', 'artist_id' => 5, 'category_id' => 5, 'image' => 'uploads/song_crimson.jpg', 'file' => 'uploads/missing_track.mp3', 'views' => 5, 'slug' => 'rock-roll-1', 'featured' => false, 'lyrics' => 'Classic rock anthem number one.'],
            // Vietnamese Music Catalog (26 tracks)
            ['id' => 37, 'title' => 'Lạc Trôi', 'artist_id' => 16, 'category_id' => 9, 'image' => 'uploads/vpop_sontung.jpg', 'file' => 'uploads/SoundHelix-Song-1.mp3', 'views' => 145, 'slug' => 'lac-troi', 'featured' => true, 'lyrics' => 'Người theo hương hoa mây mù giăng lối, làn sương khói phôi phai đưa bước ai xa rồi.'],
            ['id' => 38, 'title' => 'Nơi Này Có Anh', 'artist_id' => 16, 'category_id' => 9, 'image' => 'uploads/vpop_sontung.jpg', 'file' => 'uploads/SoundHelix-Song-2.mp3', 'views' => 192, 'slug' => 'noi-nay-co-anh', 'featured' => true, 'lyrics' => 'Cầm tay anh dựa vai anh kề bên anh nơi này có anh.'],
            ['id' => 39, 'title' => 'Chạy Ngay Đi', 'artist_id' => 16, 'category_id' => 9, 'image' => 'uploads/vpop_sontung.jpg', 'file' => 'uploads/SoundHelix-Song-3.mp3', 'views' => 118, 'slug' => 'chay-ngay-di', 'featured' => false, 'lyrics' => 'Chạy ngay đi trước khi mọi điều dần tồi tệ hơn.'],
            ['id' => 40, 'title' => 'Bắc Bling', 'artist_id' => 17, 'category_id' => 9, 'image' => 'uploads/vpop_hoaminzy.jpg', 'file' => 'uploads/SoundHelix-Song-1.mp3', 'views' => 164, 'slug' => 'bac-bling', 'featured' => true, 'lyrics' => 'Mời về miền quan họ câu ca ngân vang khắp vùng.'],
            ['id' => 41, 'title' => 'Thị Mầu', 'artist_id' => 17, 'category_id' => 9, 'image' => 'uploads/vpop_hoaminzy.jpg', 'file' => 'uploads/SoundHelix-Song-2.mp3', 'views' => 97, 'slug' => 'thi-mau', 'featured' => false, 'lyrics' => 'Ngân nga câu hát chèo vang lên giữa sân đình.'],
            ['id' => 42, 'title' => 'Mang Tiền Về Cho Mẹ', 'artist_id' => 18, 'category_id' => 11, 'image' => 'uploads/vpop_denvau.jpg', 'file' => 'uploads/SoundHelix-Song-3.mp3', 'views' => 210, 'slug' => 'mang-tien-ve-cho-me', 'featured' => true, 'lyrics' => 'Mang tiền về cho mẹ, đừng mang ưu phiền về cho mẹ.'],
            ['id' => 43, 'title' => 'Hai Triệu Năm', 'artist_id' => 18, 'category_id' => 11, 'image' => 'uploads/vpop_denvau.jpg', 'file' => 'uploads/SoundHelix-Song-1.mp3', 'views' => 134, 'slug' => 'hai-trieu-nam', 'featured' => false, 'lyrics' => 'Anh như con cáo và em như một cành nho xanh.'],
            ['id' => 44, 'title' => 'Bài Này Chill Phết', 'artist_id' => 18, 'category_id' => 11, 'image' => 'uploads/vpop_denvau.jpg', 'file' => 'uploads/SoundHelix-Song-2.mp3', 'views' => 156, 'slug' => 'bai-nay-chill-phet', 'featured' => false, 'lyrics' => 'Em dạo này ổn không, còn đi làm ở công ty cũ.'],
            ['id' => 45, 'title' => 'Đừng Hỏi Em', 'artist_id' => 19, 'category_id' => 10, 'image' => 'uploads/vpop_mytam.jpg', 'file' => 'uploads/SoundHelix-Song-3.mp3', 'views' => 108, 'slug' => 'dung-hoi-em', 'featured' => false, 'lyrics' => 'Đừng hỏi em vì sao tình yêu lại phai màu theo thời gian.'],
            ['id' => 46, 'title' => 'Hẹn Ước Từ Hư Vô', 'artist_id' => 19, 'category_id' => 10, 'image' => 'uploads/vpop_mytam.jpg', 'file' => 'uploads/SoundHelix-Song-1.mp3', 'views' => 121, 'slug' => 'hen-uoc-tu-hu-vo', 'featured' => true, 'lyrics' => 'Như một lời hẹn ước từ hư vô ta tìm thấy nhau.'],
            ['id' => 47, 'title' => 'See Tình', 'artist_id' => 20, 'category_id' => 9, 'image' => 'uploads/vpop_hoangthuylinh.jpg', 'file' => 'uploads/SoundHelix-Song-2.mp3', 'views' => 178, 'slug' => 'see-tinh', 'featured' => true, 'lyrics' => 'Tình tình tình tang tang tính, giây phút em gặp anh là biết em see tình.'],
            ['id' => 48, 'title' => 'Để Mị Nói Cho Mà Nghe', 'artist_id' => 20, 'category_id' => 9, 'image' => 'uploads/vpop_hoangthuylinh.jpg', 'file' => 'uploads/SoundHelix-Song-3.mp3', 'views' => 142, 'slug' => 'de-mi-noi-cho-ma-nghe', 'featured' => false, 'lyrics' => 'Mị còn trẻ, Mị còn muốn đi chơi giữa mùa xuân Tây Bắc.'],
            ['id' => 49, 'title' => 'Đi Đu Đưa Đi', 'artist_id' => 21, 'category_id' => 9, 'image' => 'uploads/vpop_bichphuong.jpg', 'file' => 'uploads/SoundHelix-Song-1.mp3', 'views' => 95, 'slug' => 'di-du-dua-di', 'featured' => false, 'lyrics' => 'Lúc đi hết mình lúc về hết buồn, đi đu đưa đi.'],
            ['id' => 50, 'title' => 'Bùa Yêu', 'artist_id' => 21, 'category_id' => 9, 'image' => 'uploads/vpop_bichphuong.jpg', 'file' => 'uploads/SoundHelix-Song-2.mp3', 'views' => 112, 'slug' => 'bua-yeu', 'featured' => false, 'lyrics' => 'Yêu hay không yêu nói một lời thôi.'],
            ['id' => 51, 'title' => 'Ngủ Một Mình', 'artist_id' => 22, 'category_id' => 11, 'image' => 'uploads/vpop_hieuthuhai.jpg', 'file' => 'uploads/SoundHelix-Song-3.mp3', 'views' => 169, 'slug' => 'ngu-mot-minh', 'featured' => true, 'lyrics' => 'Đêm nay anh không muốn ngủ một mình giữa thành phố đông người.'],
            ['id' => 52, 'title' => 'Không Thể Say', 'artist_id' => 22, 'category_id' => 11, 'image' => 'uploads/vpop_hieuthuhai.jpg', 'file' => 'uploads/SoundHelix-Song-1.mp3', 'views' => 138, 'slug' => 'khong-the-say', 'featured' => false, 'lyrics' => 'Uống bao nhiêu ly cũng không thể say để quên được em.'],
            ['id' => 53, 'title' => 'Có Chàng Trai Viết Lên Cây', 'artist_id' => 23, 'category_id' => 10, 'image' => 'uploads/vpop_phanmanhquynh.jpg', 'file' => 'uploads/SoundHelix-Song-2.mp3', 'views' => 185, 'slug' => 'co-chang-trai-viet-len-cay', 'featured' => true, 'lyrics' => 'Có chàng trai viết lên cây lời yêu thương cô gái ấy.'],
            ['id' => 54, 'title' => 'Hà Nội Xịn', 'artist_id' => 23, 'category_id' => 10, 'image' => 'uploads/vpop_phanmanhquynh.jpg', 'file' => 'uploads/SoundHelix-Song-3.mp3', 'views' => 74, 'slug' => 'ha-noi-xin', 'featured' => false, 'lyrics' => 'Góc phố thu vàng nhớ mùi hoa sữa nồng nàn.'],
            ['id' => 55, 'title' => 'Lạ Lùng', 'artist_id' => 24, 'category_id' => 8, 'image' => 'uploads/vpop_vucát.jpg', 'file' => 'uploads/SoundHelix-Song-1.mp3', 'views' => 149, 'slug' => 'la-lung', 'featured' => false, 'lyrics' => 'Kìa màn đêm hiu hắt, nhẹ nhàng vương đôi mắt.'],
            ['id' => 56, 'title' => 'Bước Qua Mùa Cô Đơn', 'artist_id' => 24, 'category_id' => 8, 'image' => 'uploads/vpop_vucát.jpg', 'file' => 'uploads/SoundHelix-Song-2.mp3', 'views' => 131, 'slug' => 'buoc-qua-mua-co-don', 'featured' => false, 'lyrics' => 'Mùa thu rơi nhẹ trên vai bước qua mùa cô đơn.'],
            ['id' => 57, 'title' => 'Nếu Lúc Đó', 'artist_id' => 25, 'category_id' => 11, 'image' => 'uploads/vpop_tlinh.jpg', 'file' => 'uploads/SoundHelix-Song-3.mp3', 'views' => 162, 'slug' => 'neu-luc-do', 'featured' => true, 'lyrics' => 'Nếu lúc đó em không buông tay thì chuyện mình đã khác.'],
            ['id' => 58, 'title' => 'Ghé Qua', 'artist_id' => 25, 'category_id' => 8, 'image' => 'uploads/vpop_tlinh.jpg', 'file' => 'uploads/SoundHelix-Song-1.mp3', 'views' => 89, 'slug' => 'ghe-qua', 'featured' => false, 'lyrics' => 'Chiều hoàng hôn ghé qua con dốc nhỏ bình yên.'],
            ['id' => 59, 'title' => 'Cắt Đôi Nỗi Sầu', 'artist_id' => 21, 'category_id' => 9, 'image' => 'uploads/vpop_mono.jpg', 'file' => 'uploads/SoundHelix-Song-2.mp3', 'views' => 116, 'slug' => 'cat-doi-noi-sau', 'featured' => false, 'lyrics' => 'Anh cắt đôi nỗi sầu, anh tự tay cắt đi cả bóng hình em.'],
            ['id' => 60, 'title' => 'Em Gái Mưa', 'artist_id' => 17, 'category_id' => 10, 'image' => 'uploads/vpop_erik.jpg', 'file' => 'uploads/SoundHelix-Song-3.mp3', 'views' => 93, 'slug' => 'em-gai-mua', 'featured' => false, 'lyrics' => 'Mưa trôi cả bầu trời nắng, trượt theo những nỗi buồn.'],
            ['id' => 61, 'title' => 'Tình Đầu Quá Chén', 'artist_id' => 22, 'category_id' => 9, 'image' => 'uploads/vpop_amee.jpg', 'file' => 'uploads/corrupted_vpop.mp3', 'views' => 67, 'slug' => 'tinh-dau-qua-chen', 'featured' => false, 'lyrics' => 'Tình đầu như ly rượu đầy khiến ta say quên lối về.'],
            ['id' => 62, 'title' => 'Duyên Phận (Bolero)', 'artist_id' => 19, 'category_id' => 12, 'image' => 'uploads/vpop_trucnhan.jpg', 'file' => 'uploads/SoundHelix-Song-1.mp3', 'views' => 84, 'slug' => 'duyen-phan-bolero', 'featured' => false, 'lyrics' => 'Phận là con gái chưa một lần yêu ai nhìn về tương lai.'],
            ['id' => 63, 'title' => 'Seoul Neon', 'artist_id' => 4, 'category_id' => 13, 'country' => 'Hàn Quốc', 'image' => 'uploads/song_neon.jpg', 'file' => 'uploads/SoundHelix-Song-2.mp3', 'views' => 126, 'slug' => 'seoul-neon', 'featured' => true, 'lyrics' => 'Dancing under Seoul neon lights all night long.'],
            ['id' => 64, 'title' => 'Starlight Seoul', 'artist_id' => 13, 'category_id' => 13, 'country' => 'Hàn Quốc', 'image' => 'uploads/song_starlight.jpg', 'file' => 'uploads/SoundHelix-Song-3.mp3', 'views' => 98, 'slug' => 'starlight-seoul', 'featured' => false, 'lyrics' => 'Shining bright like a K-Pop starlight.'],
            ['id' => 65, 'title' => 'Tokyo Midnight', 'artist_id' => 8, 'category_id' => 14, 'country' => 'Nhật Bản', 'image' => 'uploads/song_midnight.jpg', 'file' => 'uploads/SoundHelix-Song-1.mp3', 'views' => 114, 'slug' => 'tokyo-midnight', 'featured' => true, 'lyrics' => 'Walking through Shibuya under Tokyo midnight rain.'],
            ['id' => 66, 'title' => 'Sakura Breeze', 'artist_id' => 15, 'category_id' => 14, 'country' => 'Nhật Bản', 'image' => 'uploads/song_velvet.jpg', 'file' => 'uploads/Yiruma - River Flows in You.mp3', 'views' => 79, 'slug' => 'sakura-breeze', 'featured' => false, 'lyrics' => 'Cherry blossoms drifting in the spring breeze.'],
        ];
        foreach ($songs as $s) {
            if (!isset($s['country'])) {
                $s['country'] = match (true) {
                    $s['id'] >= 37 && $s['id'] <= 62 => 'Việt Nam',
                    in_array($s['artist_id'], [1], true) => 'Châu Phi',
                    in_array($s['artist_id'], [12], true) => 'Châu Âu',
                    default => 'US-UK',
                };
            }
            Song::create(array_merge(['user_id' => 1], $s));
        }

        $favs = [
            [1, 3], [1, 10], [1, 38], [1, 42],
            [3, 2], [3, 3], [3, 37],
            [4, 10], [4, 47], [5, 51], [6, 53], [7, 55],
        ];
        foreach ($favs as [$uid, $sid]) {
            Favorite::create(['user_id' => $uid, 'song_id' => $sid]);
        }

        $comments = [
            ['song_id' => 3, 'user_id' => 3, 'user_name' => 'John', 'comment' => 'Great melody and super relaxing vocals!'],
            ['song_id' => 3, 'user_id' => 4, 'user_name' => 'minhanh', 'comment' => 'Listening to this on repeat all day.'],
            ['song_id' => 10, 'user_id' => 5, 'user_name' => 'hoangnam', 'comment' => 'The synth bassline in Midnight Pulse hits hard!'],
            ['song_id' => 10, 'user_id' => 6, 'user_name' => 'linhchi', 'comment' => 'Best night drive track on SoundWave.'],
            ['song_id' => 38, 'user_id' => 7, 'user_name' => 'quocbao', 'comment' => 'Nghe lại Nơi Này Có Anh vẫn thấy bồi hồi như ngày đầu!'],
            ['song_id' => 42, 'user_id' => 8, 'user_name' => 'thutrang', 'comment' => 'Nhạc Đen Vâu câu nào cũng thấm, nghe mãi không chán.'],
            ['song_id' => 47, 'user_id' => 9, 'user_name' => 'ducmanh', 'comment' => 'Giai điệu See Tình bắt tai cực kỳ!'],
            ['song_id' => 53, 'user_id' => 10, 'user_name' => 'khanhvy', 'comment' => 'Nhạc Phan Mạnh Quỳnh luôn mang lại cảm xúc sâu lắng.'],
            ['song_id' => 55, 'user_id' => 3, 'user_name' => 'John', 'comment' => 'Lạ Lùng nghe buổi tối chill hết nấc.'],
            ['song_id' => 57, 'user_id' => 4, 'user_name' => 'minhanh', 'comment' => 'Giọng tlinh bài này quá cảm xúc.'],
        ];
        foreach ($comments as $cm) {
            Comment::create($cm);
        }
    }
}
