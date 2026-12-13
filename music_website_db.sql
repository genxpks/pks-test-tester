-- phpMyAdmin SQL Dump
-- Database: `music_website_db`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `favorites`;
DROP TABLE IF EXISTS `comments`;
DROP TABLE IF EXISTS `songs`;
DROP TABLE IF EXISTS `artists`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(10) NOT NULL,
  `date` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `username` (`username`),
  KEY `email` (`email`),
  KEY `date` (`date`),
  KEY `role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `date`) VALUES
(1, 'admin', 'email@email.com', '$2y$10$QKjydkzNslVlmJKZ5S2t0Ogf553y8AzR16bEsxz.EtzkDG3woZuJq', 'admin', '2022-06-24 09:48:57'),
(2, 'superadmin', 'admin2@pkstech.com.vn', '$2y$10$QKjydkzNslVlmJKZ5S2t0Ogf553y8AzR16bEsxz.EtzkDG3woZuJq', 'admin', '2024-01-10 08:30:00'),
(3, 'John', 'john@email.com', '$2y$10$70yB6Eh8FyqIp7bR9IMCy.GYq4dKdmGjwpNrUXo4/8Nr0b.NhhQW2', 'user', '2022-06-24 10:44:19'),
(4, 'minhanh', 'minhanh@email.com', '$2y$10$QKjydkzNslVlmJKZ5S2t0Ogf553y8AzR16bEsxz.EtzkDG3woZuJq', 'user', '2024-02-14 14:20:00'),
(5, 'hoangnam', 'hoangnam@email.com', '$2y$10$QKjydkzNslVlmJKZ5S2t0Ogf553y8AzR16bEsxz.EtzkDG3woZuJq', 'user', '2024-03-01 09:15:00'),
(6, 'linhchi', 'linhchi@email.com', '$2y$10$QKjydkzNslVlmJKZ5S2t0Ogf553y8AzR16bEsxz.EtzkDG3woZuJq', 'user', '2024-03-18 19:05:00'),
(7, 'quocbao', 'quocbao@email.com', '$2y$10$QKjydkzNslVlmJKZ5S2t0Ogf553y8AzR16bEsxz.EtzkDG3woZuJq', 'user', '2024-04-05 11:45:00'),
(8, 'thutrang', 'thutrang@email.com', '$2y$10$QKjydkzNslVlmJKZ5S2t0Ogf553y8AzR16bEsxz.EtzkDG3woZuJq', 'user', '2024-05-12 16:30:00'),
(9, 'ducmanh', 'ducmanh@email.com', '$2y$10$QKjydkzNslVlmJKZ5S2t0Ogf553y8AzR16bEsxz.EtzkDG3woZuJq', 'user', '2024-06-20 20:10:00'),
(10, 'khanhvy', 'khanhvy@email.com', '$2y$10$QKjydkzNslVlmJKZ5S2t0Ogf553y8AzR16bEsxz.EtzkDG3woZuJq', 'user', '2024-07-08 07:50:00');

-- --------------------------------------------------------
-- Table structure for table `categories`
-- --------------------------------------------------------

CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category` varchar(30) NOT NULL,
  `disabled` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `disabled` (`disabled`),
  KEY `category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categories` (`id`, `category`, `disabled`) VALUES
(1, 'Pop', 0),
(2, 'Country', 0),
(3, 'R&B', 0),
(4, 'Dance', 0),
(5, 'Rock', 0),
(6, 'Jazz', 0),
(7, 'Lo-fi', 1),
(8, 'Indie', 0);

-- --------------------------------------------------------
-- Table structure for table `artists`
-- --------------------------------------------------------

CREATE TABLE `artists` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `bio` text NOT NULL,
  `user_id` int(11) NOT NULL,
  `image` varchar(1024) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `name` (`name`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `artists` (`id`, `name`, `bio`, `user_id`, `image`) VALUES
(1, 'Diamond', 'East African Bongo Flava recording artist and performer.', 1, 'uploads/Diamond-Platnumz-press-2021-bb11-2021-billboard-1548-1628187990.jpg'),
(2, 'Ed sheeran', 'English singer-songwriter known for acoustic pop and folk ballads.', 1, 'uploads/791a047636136702e25ba1096b11cfe7.jpg'),
(4, 'alicia keyz', 'Grammy-winning R&B and soul pianist, vocalist, and composer.', 1, 'uploads/Billy-Joe-Armstrong.jpg'),
(5, 'Nova Pulse', 'Electronic synth-pop producer blending retro 80s melodies with modern beats.', 1, 'uploads/artist_nova.jpg'),
(6, 'Kael Vance', 'Alternative rock guitarist and vocalist from Seattle.', 1, 'uploads/artist_kael.jpg'),
(7, 'Luna Reyes', 'Smooth jazz saxophonist and late-night vocalists.', 1, 'uploads/artist_luna.jpg'),
(8, 'Orion Reed', 'Acoustic country storyteller and multi-instrumentalist.', 1, 'uploads/artist_orion.jpg'),
(9, 'Aria Chen', 'Indie dream-pop singer-songwriter with atmospheric soundscapes.', 1, 'uploads/artist_aria.jpg'),
(10, 'Echo Drift', 'Ambient and lo-fi beatmaker crafting chill study instrumentals.', 1, 'uploads/artist_echo.jpg'),
(11, 'Zenith Wave', 'High-energy EDM and dance-floor remix collective.', 1, 'uploads/artist_zenith.jpg'),
(12, 'Milo Brooks', 'Contemporary R&B crooner with soulful harmonies.', 1, 'uploads/artist_milo.jpg'),
(13, 'Soren Lind', 'Nordic indie-folk composer and fingerstyle guitarist.', 1, 'uploads/artist_soren.jpg'),
(14, 'Lyra Sol', 'Latin-pop and dance crossover artist.', 1, 'uploads/artist_lyra.jpg'),
(15, 'Vex Mercer', 'Classic rock and blues revivalist.', 1, 'uploads/artist_vex.jpg'),
(16, 'Ivy Lane', 'Minimalist jazz-pop pianist and lyricist.', 1, 'uploads/artist_ivy.jpg');

-- --------------------------------------------------------
-- Table structure for table `songs`
-- --------------------------------------------------------

CREATE TABLE `songs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `user_id` int(11) NOT NULL,
  `artist_id` int(11) NOT NULL,
  `image` varchar(1024) NOT NULL,
  `file` varchar(1024) NOT NULL,
  `category_id` int(11) NOT NULL,
  `date` datetime NOT NULL,
  `views` int(11) NOT NULL DEFAULT 0,
  `slug` varchar(100) NOT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `lyrics` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `artist_id` (`artist_id`),
  KEY `category_id` (`category_id`),
  KEY `views` (`views`),
  KEY `date` (`date`),
  KEY `title` (`title`),
  KEY `slug` (`slug`),
  KEY `featured` (`featured`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `songs` (`id`, `title`, `user_id`, `artist_id`, `image`, `file`, `category_id`, `date`, `views`, `slug`, `featured`, `lyrics`) VALUES
(1, 'One in a million', 1, 1, 'uploads/9464b890819e224b.jpg', 'uploads/05.One_inna_million ft Rj Kanierra.mp3', 4, '2022-06-24 12:52:59', 13, 'one-in-a-million', 0, 'You are one in a million shining bright tonight.'),
(2, 'Mad over me', 1, 1, 'uploads/452771.jpg', 'uploads/05.One_inna_million ft Rj Kanierra.mp3', 4, '2022-06-24 12:59:04', 25, 'mad-over-me', 1, 'Dancing under neon lights until the morning comes.'),
(3, 'baby', 1, 2, 'uploads/791a047636136702e25ba1096b11cfe7.jpg', 'uploads/05.One_inna_million ft Rj Kanierra.mp3', 1, '2022-06-24 13:23:49', 42, 'baby', 1, 'Hold me close baby through the quiet storm.'),
(4, 'Soulful', 1, 2, 'uploads/pexels-photo-4654051.jpg', 'uploads/Adele - Hello (Lyrics).mp3', 1, '2022-06-25 09:04:08', 18, 'soulful', 0, 'Every chord carries a soulful memory.'),
(5, 'Say something', 1, 4, 'uploads/91234813c5767cf0fdb35529f756cf74.jpg', 'uploads/David Kushner - Daylight.mp3', 3, '2022-06-25 09:06:27', 31, 'say-something', 0, 'Say something before the daylight fades away.'),
(6, 'Someday', 1, 4, 'uploads/pexels-photo-3756774.jpeg', 'uploads/Imagine Dragons - Thunder (Lyrics).mp3', 2, '2022-06-25 10:24:01', 9, 'someday', 0, 'Someday we will look back and smile.'),
(7, 'Everywhere is home', 1, 2, 'uploads/pexels-photo-3757004.jpeg', 'uploads/One Republic - Secrets (Lyrics).mp3', 2, '2022-06-25 10:24:43', 14, 'everywhere-is-home', 0, 'Wherever the road leads, everywhere is home.'),
(8, 'She be mine', 1, 1, 'uploads/Rihanna.-Photo-W-Magazine.jpg', 'uploads/Sean Kingston, Justin Bieber - Eenie Meenie (Lyrics).mp3', 3, '2022-06-25 10:25:42', 22, 'she-be-mine', 0, 'Rhythm and blues under the city skyline.'),
(9, 'Play all the way', 1, 4, 'uploads/Sarkodie.jpg', 'uploads/Shake It Off (With Lyrics) - Taylor Swift.mp3', 1, '2022-06-25 10:26:16', 19, 'play-all-the-way', 0, 'Play the melody all the way to dawn.'),
(10, 'Midnight Pulse', 1, 5, 'uploads/song_midnight.jpg', 'uploads/SoundHelix-Song-1.mp3', 4, '2024-08-01 10:00:00', 55, 'midnight-pulse', 1, 'Electric pulse beating in the midnight air.'),
(11, 'Horizon Line', 1, 6, 'uploads/song_horizon.jpg', 'uploads/Linkin Park - In the End (Lyrics).mp3', 5, '2024-08-02 11:15:00', 37, 'horizon-line', 1, 'Chasing the distant horizon line.'),
(12, 'Neon Velvet', 1, 5, 'uploads/song_neon.jpg', 'uploads/y2mate.com - The Weeknd  Blinding Lights Official Video.mp3', 4, '2024-08-03 12:30:00', 64, 'neon-velvet', 1, 'Blinding lights reflect on neon velvet.'),
(13, 'Velvet Rain', 1, 7, 'uploads/song_velvet.jpg', 'uploads/Yiruma - River Flows in You.mp3', 6, '2024-08-04 14:00:00', 28, 'velvet-rain', 0, 'Soft saxophone notes in the velvet rain.'),
(14, 'Starlight Drift', 1, 9, 'uploads/song_starlight.jpg', 'uploads/Flawed Mangoes - Killswitch Lullaby.mp3', 8, '2024-08-05 15:20:00', 41, 'starlight-drift', 1, 'Drifting slowly beneath the starlight.'),
(15, 'Ocean Echoes', 1, 13, 'uploads/song_ocean.jpg', 'uploads/SoundHelix-Song-2.mp3', 8, '2024-08-06 16:40:00', 17, 'ocean-echoes', 0, 'Waves whisper ocean echoes to the shore.'),
(16, 'Golden Hour', 1, 8, 'uploads/song_golden.jpg', 'uploads/Vance Joy - ''Riptide'' Official Video.mp3', 2, '2024-08-07 17:10:00', 33, 'golden-hour', 0, 'Acoustic strings during the golden hour.'),
(17, 'Crimson Sky', 1, 15, 'uploads/song_crimson.jpg', 'uploads/SoundHelix-Song-3.mp3', 5, '2024-08-08 18:00:00', 29, 'crimson-sky', 0, 'Thunder rolls across the crimson sky.'),
(18, 'Faded Memories', 1, 11, 'uploads/Faded.jpg', 'uploads/y2mate.com - Alan Walker  Faded.mp3', 4, '2024-08-09 19:25:00', 88, 'faded-memories', 1, 'Where are you now when memories fade.'),
(19, 'Rap Symphony', 1, 6, 'uploads/Song_Rap_God.jpg', 'uploads/y2mate.com - Eminem  Rap God Explicit.mp3', 5, '2024-08-10 20:00:00', 76, 'rap-symphony', 0, 'Fast rhymes over a heavy rock beat.'),
(20, 'See You Tomorrow', 1, 12, 'uploads/01.jpg', 'uploads/Wiz Khalifa - See You Again ft. Charlie Puth (Lyrics).mp3', 3, '2024-08-11 09:00:00', 51, 'see-you-tomorrow', 0, 'It has been a long day without you my friend.'),
(21, 'Coffee & Vinyl', 1, 10, 'uploads/02.jpg', 'uploads/SoundHelix-Song-1.mp3', 7, '2024-08-12 08:30:00', 15, 'coffee-and-vinyl', 0, 'Warm lo-fi crackle on a rainy morning.'),
(22, 'Rainy Window', 1, 10, 'uploads/03.jpg', 'uploads/SoundHelix-Song-2.mp3', 7, '2024-08-13 09:45:00', 12, 'rainy-window', 0, 'Study beats beside the rainy window.'),
(23, 'Blue Note Cafe', 1, 16, 'uploads/04.jpg', 'uploads/Yiruma - River Flows in You.mp3', 6, '2024-08-14 21:00:00', 24, 'blue-note-cafe', 0, 'Piano keys echoing inside Blue Note Cafe.'),
(24, 'Solstice Dance', 1, 14, 'uploads/05.jpg', 'uploads/SoundHelix-Song-3.mp3', 4, '2024-08-15 22:15:00', 39, 'solstice-dance', 0, 'Summer solstice rhythm keeps us moving.'),
(25, 'Dusty Boots', 1, 8, 'uploads/07.jpg', 'uploads/David Kushner - Daylight.mp3', 2, '2024-08-16 10:30:00', 11, 'dusty-boots', 0, 'Dusty boots on an open country highway.'),
(26, 'Silver Lining', 1, 9, 'uploads/08.jpg', 'uploads/One Republic - Secrets (Lyrics).mp3', 8, '2024-08-17 11:40:00', 27, 'silver-lining', 0, 'Searching for the silver lining in the clouds.'),
(27, 'Amber Glow', 1, 16, 'uploads/09.jpg', 'uploads/Flawed Mangoes - Killswitch Lullaby.mp3', 6, '2024-08-18 13:50:00', 20, 'amber-glow', 0, 'Jazz chords bathed in amber glow.'),
(28, 'Midnight Pulse Remix', 1, 11, 'uploads/10.jpg', 'uploads/SoundHelix-Song-1.mp3', 4, '2024-08-19 15:00:00', 44, 'midnight-pulse', 0, 'Club remix of Midnight Pulse.'),
(29, 'Timberland Road', 1, 8, 'uploads/ALang di bo.jpg', 'uploads/Vance Joy - ''Riptide'' Official Video.mp3', 2, '2024-08-20 16:20:00', 16, 'timberland-road', 0, 'Walking down the quiet Timberland Road.'),
(30, 'Electric Dreams', 1, 5, 'uploads/Esperanza Spalding.jpg', 'uploads/Imagine Dragons - Thunder (Lyrics).mp3', 1, '2024-08-21 17:30:00', 48, 'electric-dreams', 1, 'Synthesizers painting electric dreams.'),
(31, 'Glass Harbor', 1, 13, 'uploads/Protoje.jpg', 'uploads/SoundHelix-Song-2.mp3', 8, '2024-08-22 18:40:00', 21, 'glass-harbor', 0, 'Quiet boats resting at Glass Harbor.'),
(32, 'Silk & Honey', 1, 12, 'uploads/adxLR3J.jpeg', 'uploads/Adele - Hello (Lyrics).mp3', 3, '2024-08-23 19:50:00', 35, 'silk-and-honey', 0, 'Smooth vocals like silk and honey.'),
(33, 'Firefly Waltz', 1, 14, 'uploads/artworks-Eke4dWZTIrXCkXPW-hX2ihg-t1080x1080.jpg', 'uploads/Shake It Off (With Lyrics) - Taylor Swift.mp3', 1, '2024-08-24 20:10:00', 30, 'firefly-waltz', 0, 'Fireflies dancing in the summer waltz.'),
(34, 'Iron Thunder', 1, 15, 'uploads/eminem.jpg', 'uploads/Linkin Park - In the End (Lyrics).mp3', 5, '2024-08-25 21:20:00', 46, 'iron-thunder', 0, 'Heavy drums like iron thunder.'),
(35, 'Broken Echo', 1, 9, 'uploads/nonexistent_cover.jpg', 'uploads/SoundHelix-Song-3.mp3', 8, '2024-08-26 22:30:00', 8, 'broken-echo', 0, 'Echoes across an empty hall.'),
(36, 'Rock & Roll #1', 1, 6, 'uploads/song_crimson.jpg', 'uploads/missing_track.mp3', 5, '2024-08-27 23:40:00', 5, 'rock-roll-1', 0, 'Classic rock anthem number one.');

-- --------------------------------------------------------
-- Table structure for table `favorites`
-- --------------------------------------------------------

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `song_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_song` (`user_id`, `song_id`),
  KEY `user_id` (`user_id`),
  KEY `song_id` (`song_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `favorites` (`id`, `user_id`, `song_id`, `created_at`) VALUES
(1, 1, 3, '2024-09-01 10:00:00'),
(2, 1, 10, '2024-09-01 10:05:00'),
(3, 1, 12, '2024-09-01 10:10:00'),
(4, 1, 18, '2024-09-01 10:15:00'),
(5, 3, 2, '2024-09-02 11:00:00'),
(6, 3, 3, '2024-09-02 11:05:00'),
(7, 3, 14, '2024-09-02 11:10:00'),
(8, 4, 10, '2024-09-03 14:20:00'),
(9, 4, 18, '2024-09-03 14:25:00'),
(10, 5, 11, '2024-09-04 16:00:00'),
(11, 6, 13, '2024-09-05 18:30:00'),
(12, 7, 16, '2024-09-06 09:15:00');

-- --------------------------------------------------------
-- Table structure for table `comments`
-- --------------------------------------------------------

CREATE TABLE `comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `song_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `user_name` varchar(100) NOT NULL,
  `comment` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `song_id` (`song_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `comments` (`id`, `song_id`, `user_id`, `user_name`, `comment`, `created_at`) VALUES
(1, 3, 3, 'John', 'Great melody and super relaxing vocals!', '2024-09-01 12:00:00'),
(2, 3, 4, 'minhanh', 'Listening to this on repeat all day.', '2024-09-01 13:15:00'),
(3, 10, 5, 'hoangnam', 'The synth bassline in Midnight Pulse hits hard!', '2024-09-02 14:30:00'),
(4, 10, 6, 'linhchi', 'Best night drive track on SoundWave.', '2024-09-02 15:45:00'),
(5, 12, 7, 'quocbao', 'Neon Velvet has amazing production quality.', '2024-09-03 16:20:00'),
(6, 18, 8, 'thutrang', 'Classic EDM vibes, never gets old.', '2024-09-04 17:10:00'),
(7, 11, 9, 'ducmanh', 'Awesome guitar riff!', '2024-09-05 18:05:00'),
(8, 14, 10, 'khanhvy', 'Starlight Drift is perfect for late night coding.', '2024-09-06 20:00:00'),
(9, 2, 3, 'John', 'Energy is off the charts!', '2024-09-07 09:30:00'),
(10, 13, 4, 'minhanh', 'Soothing jazz track for rainy afternoons.', '2024-09-08 15:00:00');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
