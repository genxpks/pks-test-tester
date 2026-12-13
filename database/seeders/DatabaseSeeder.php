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
        ];
        foreach ($artists as $a) {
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
        ];
        foreach ($songs as $s) {
            Song::create(array_merge(['user_id' => 1], $s));
        }

        $favs = [
            [1, 3], [1, 10], [1, 12], [1, 18],
            [3, 2], [3, 3], [3, 14],
            [4, 10], [4, 18], [5, 11], [6, 13], [7, 16],
        ];
        foreach ($favs as [$uid, $sid]) {
            Favorite::create(['user_id' => $uid, 'song_id' => $sid]);
        }

        $comments = [
            ['song_id' => 3, 'user_id' => 3, 'user_name' => 'John', 'comment' => 'Great melody and super relaxing vocals!'],
            ['song_id' => 3, 'user_id' => 4, 'user_name' => 'minhanh', 'comment' => 'Listening to this on repeat all day.'],
            ['song_id' => 10, 'user_id' => 5, 'user_name' => 'hoangnam', 'comment' => 'The synth bassline in Midnight Pulse hits hard!'],
            ['song_id' => 10, 'user_id' => 6, 'user_name' => 'linhchi', 'comment' => 'Best night drive track on SoundWave.'],
            ['song_id' => 12, 'user_id' => 7, 'user_name' => 'quocbao', 'comment' => 'Neon Velvet has amazing production quality.'],
            ['song_id' => 18, 'user_id' => 8, 'user_name' => 'thutrang', 'comment' => 'Classic EDM vibes, never gets old.'],
            ['song_id' => 11, 'user_id' => 9, 'user_name' => 'ducmanh', 'comment' => 'Awesome guitar riff!'],
            ['song_id' => 14, 'user_id' => 10, 'user_name' => 'khanhvy', 'comment' => 'Starlight Drift is perfect for late night coding.'],
            ['song_id' => 2, 'user_id' => 3, 'user_name' => 'John', 'comment' => 'Energy is off the charts!'],
            ['song_id' => 13, 'user_id' => 4, 'user_name' => 'minhanh', 'comment' => 'Soothing jazz track for rainy afternoons.'],
        ];
        foreach ($comments as $cm) {
            Comment::create($cm);
        }
    }
}
