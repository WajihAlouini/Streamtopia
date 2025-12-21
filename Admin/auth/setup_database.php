<!DOCTYPE html>
<html>
<head>
    <title>Database Setup</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 { color: #333; }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .warning { color: #ffc107; }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px;
        }
        .btn:hover { background: #0056b3; }
        pre {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Database Setup</h1>
        
        <?php
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        
        if (isset($_GET['run'])) {
            echo "<h2>Running setup...</h2>";
            
            try {
                // First, connect without specifying a database to create it
                $pdo = new PDO("mysql:host=localhost", "root", "");
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Create database if it doesn't exist
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `topia` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
                echo "<p class='success'>✓ Database 'topia' created or already exists</p>";
                
                // Now connect to the topia database
                $pdo = new PDO("mysql:host=localhost;dbname=topia", "root", "");
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                echo "<p class='success'>✓ Connected to database 'topia'</p>";
                
                // Optional: Clean reset if requested
                if (isset($_GET['reset'])) {
                    echo "<h3>🧹 Performing full reset...</h3>";
                    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
                    $pdo->exec("DROP TABLE IF EXISTS `abonnement` ");
                    $pdo->exec("DROP TABLE IF EXISTS `accounts` ");
                    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
                    echo "<p class='warning'>✓ Tables dropped for clean start</p>";
                }

                // Create accounts table
                echo "<h3>Creating accounts table...</h3>";
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS `accounts` (
                      `User_id` int(11) NOT NULL AUTO_INCREMENT,
                      `Name` varchar(30) NOT NULL,
                      `Password` varchar(50) NOT NULL,
                      `Email` varchar(60) NOT NULL,
                      `age` int(11) NOT NULL,
                      `role` ENUM('user', 'admin') NOT NULL DEFAULT 'user',
                      PRIMARY KEY (`User_id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                ");
                echo "<p class='success'>✓ Created accounts table</p>";
                
                // Create abonnement table
                echo "<h3>Creating abonnement table...</h3>";
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS `abonnement` (
                      `id_abon` int(11) NOT NULL AUTO_INCREMENT,
                      `User_id` int(11) NOT NULL,
                      `vod` int(11) NOT NULL DEFAULT 0,
                      `audio_books` int(11) NOT NULL DEFAULT 0,
                      `iptv` int(11) NOT NULL DEFAULT 0,
                      `date_deb` date NOT NULL,
                      `date_fin` date NOT NULL,
                      PRIMARY KEY (`id_abon`),
                      KEY `jointure` (`User_id`),
                      CONSTRAINT `abonnement_ibfk_1` FOREIGN KEY (`User_id`) REFERENCES `accounts` (`User_id`) ON DELETE CASCADE ON UPDATE CASCADE
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                ");
                echo "<p class='success'>✓ Created abonnement table</p>";
                
                // Insert test data
                echo "<h3>Adding test data...</h3>";
                $pdo->exec("
                    INSERT IGNORE INTO `accounts` (`User_id`, `Name`, `Password`, `Email`, `age`, `role`) VALUES
                    (1, 'pablo', 'lotfi', 'bensalemamine60@gmail.com', 33, 'admin'),
                    (2, 'ghof', 'ghof', 'ghofghof@gmail.com', 77, 'user'),
                    (3, 'assil', 'assil', 'assil@gmail.com', 39, 'user')
                ");
                echo "<p class='success'>✓ Added test users (IDs 1-3)</p>";
                
                $pdo->exec("
                    INSERT IGNORE INTO `abonnement` (`id_abon`, `User_id`, `vod`, `audio_books`, `iptv`, `date_deb`, `date_fin`) VALUES
                    (1, 1, 0, 1, 0, '2023-05-12', '2025-12-31'),
                    (2, 2, 1, 1, 1, '2023-05-12', '2025-12-31'),
                    (3, 3, 0, 0, 1, '2023-05-12', '2025-12-31')
                ");
                echo "<p class='success'>✓ Added subscription data (IDs 1-3)</p>";

                // Cinema
                echo "<h3>Setting up Cinema...</h3>";
                $pdo->exec("CREATE TABLE IF NOT EXISTS `actor` (`id` int(11) NOT NULL AUTO_INCREMENT, `nom` varchar(50) NOT NULL, `prenom` varchar(255) NOT NULL, `dateN` date NOT NULL, `img` varchar(255) NOT NULL, PRIMARY KEY (`id`), UNIQUE KEY `nom` (`nom`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $pdo->exec("CREATE TABLE IF NOT EXISTS `genre` (`id` int(11) NOT NULL AUTO_INCREMENT, `nomg` varchar(50) NOT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $pdo->exec("CREATE TABLE IF NOT EXISTS `movie` (`id` int(11) NOT NULL AUTO_INCREMENT, `nom` varchar(50) NOT NULL, `DescF` varchar(400) NOT NULL, `trailer` varchar(255) NOT NULL, `UrlF` varchar(255) NOT NULL, `duree` varchar(255) NOT NULL, `Released` date NOT NULL, `imgs` varchar(255) NOT NULL, `actor_id` int(11) NOT NULL, `genre_id` int(11) NOT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $pdo->exec("CREATE TABLE IF NOT EXISTS `rate` (`id` int(11) NOT NULL AUTO_INCREMENT, `rating` varchar(50) NOT NULL, `movie_id` int(11) NOT NULL, `genre_id` int(11) NOT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                // Add sample cinema data
                $pdo->exec("INSERT IGNORE INTO `actor` (`id`, `nom`, `prenom`, `dateN`, `img`) VALUES (1, 'actor1', 'John', '1985-04-12', 'actor1.jpg'), (2, 'actor2', 'Jane', '1990-08-22', 'actor2.jpg')");
                $pdo->exec("INSERT IGNORE INTO `genre` (`id`, `nomg`) VALUES (1, 'Action, Adventure, Science Fiction'), (2, 'Drama, History')");
                $pdo->exec("INSERT IGNORE INTO `movie` (`id`, `nom`, `DescF`, `trailer`, `UrlF`, `duree`, `Released`, `imgs`, `actor_id`, `genre_id`) VALUES 
                    (1, 'Avatar', 'In the 22nd century, a paraplegic Marine is dispatched to the moon Pandora.', 'CM79GTEm2ps', 'ZekafEW6vJs', '162', '2009-12-18', 'avatar.jpeg', 1, 1),
                    (2, 'Spider-Man', 'Following the events of Captain America: Civil War, Peter Parker tries to balance his life.', 'rk-dF1lIbIg', 'S8ZUtWTuHT4', '133', '2017-07-07', 'spider.jpg', 2, 1),
                    (3, 'Madagascar', 'A group of animals who have spent all their life in a New York zoo end up in the jungles of Madagascar.', 'orAqhC-Hp_o', 'iIKOCMNvm70', '86', '2005-05-27', 'MADAGASCAR.jpg', 1, 2)");
                echo "<p class='success'>✓ Cinema tables created with sample movies</p>";

                // Library (Books)
                echo "<h3>Setting up Library...</h3>";
                $pdo->exec("CREATE TABLE IF NOT EXISTS `writer` (`id` int(11) NOT NULL AUTO_INCREMENT, `nom` varchar(50) NOT NULL, `prenom` varchar(255) NOT NULL, `daten` date NOT NULL, `img` varchar(255) NOT NULL, PRIMARY KEY (`id`), UNIQUE KEY `nom` (`nom`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $pdo->exec("CREATE TABLE IF NOT EXISTS `types` (`id` int(11) NOT NULL AUTO_INCREMENT, `nomt` varchar(50) NOT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $pdo->exec("CREATE TABLE IF NOT EXISTS `books` (`id` int(11) NOT NULL AUTO_INCREMENT, `nomB` varchar(50) NOT NULL, `DescB` varchar(700) NOT NULL, `UrlB` varchar(255) NOT NULL, `duree` varchar(255) NOT NULL, `Released` date NOT NULL, `imgB` varchar(255) NOT NULL, `writer_id` int(11) NOT NULL, `types_id` int(11) NOT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $pdo->exec("CREATE TABLE IF NOT EXISTS `rates` (`id` int(11) NOT NULL AUTO_INCREMENT, `rating` varchar(50) NOT NULL, `book_id` int(11) NOT NULL, `types_id` int(11) NOT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                // Add sample library data
                $pdo->exec("INSERT IGNORE INTO `writer` (`id`, `nom`, `prenom`, `daten`, `img`) VALUES (1, 'James Clear', 'James', '1986-01-22', 'jamesclear.jpg'), (2, 'George Orwell', 'George', '1903-06-25', 'orwell.jpg')");
                $pdo->exec("INSERT IGNORE INTO `types` (`id`, `nomt`) VALUES (1, 'Self-Help'), (2, 'Fiction'), (3, 'History')");
                $pdo->exec("INSERT IGNORE INTO `books` (`id`, `nomB`, `DescB`, `UrlB`, `duree`, `Released`, `imgB`, `writer_id`, `types_id`) VALUES 
                    (1, 'Atomic Habits', 'An Easy & Proven Way to Build Good Habits & Break Bad Ones', 'j2_R9JHQAMs', '320', '2018-10-16', 'atomic.jpg', 1, 1),
                    (2, '1984', 'A dystopian social science fiction novel and cautionary tale about totalitarianism.', 'j2_R9JHQAMs', '328', '1949-06-08', '1984.jpg', 2, 2),
                    (3, 'Animal Farm', 'An allegorical novella reflecting events leading up to the Russian Revolution.', 'j2_R9JHQAMs', '112', '1945-08-17', 'animalfarm.jpg', 2, 2)");
                echo "<p class='success'>✓ Library tables created with sample books</p>";

                // IPTV
                echo "<h3>Setting up IPTV...</h3>";
                $pdo->exec("CREATE TABLE IF NOT EXISTS `iptv_category` (`id_category` int(11) NOT NULL AUTO_INCREMENT, `nom_category` varchar(50) NOT NULL, PRIMARY KEY (`id_category`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $pdo->exec("CREATE TABLE IF NOT EXISTS `iptv_channel` (`id_channel` int(11) NOT NULL AUTO_INCREMENT, `nom_channel` varchar(30) NOT NULL, `url` varchar(100) NOT NULL, `frame` varchar(50) NOT NULL, `image` text NOT NULL, `id_category` int(11) NOT NULL, `raiting` int(11) NOT NULL DEFAULT 0, `vote_count` int(11) NOT NULL DEFAULT 0, PRIMARY KEY (`id_channel`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                
                // Add vote_count column if table already exists but column is missing
                try {
                    $pdo->exec("ALTER TABLE `iptv_channel` ADD COLUMN `vote_count` int(11) NOT NULL DEFAULT 0 AFTER `raiting` ");
                } catch (Exception $e) {
                    // Column might already exist, ignore error
                }
                $pdo->exec("INSERT IGNORE INTO `iptv_category` (`id_category`, `nom_category`) VALUES 
                    (1, 'Tunisian'), 
                    (2, 'Bein Sports'), 
                    (3, 'Kids Channels'),
                    (4, 'News'),
                    (5, 'Entertainment'),
                    (6, 'Music'),
                    (7, 'Documentaries')");
                $pdo->exec("INSERT IGNORE INTO `iptv_channel` (`id_channel`, `nom_channel`, `url`, `frame`, `image`, `id_category`, `raiting`, `vote_count`) VALUES 
                    (1, 'Alwataneya 1 Live', 'https://www.youtube.com/watch?v=Bz8j9M8BuXE', '', 'alwataneya 1.png', 1, 5, 1),
                    (2, 'Alwataneya 2 Live', 'https://www.youtube.com/watch?v=1SxvIr3Pp3U', '', 'wataneya 2.png', 1, 3, 1),
                    (3, 'Elhiwar Ettounsi', 'https://www.youtube.com/watch?v=PGUTqEHDTAY', '', 'elhiwar ettounsi.jpg', 1, 4, 2),
                    (4, 'Nessma TV', 'https://www.youtube.com/watch?v=example1', '', 'nessma.png', 1, 6, 2),
                    (5, 'Bein Sports 1 HD', 'https://www.youtube.com/watch?v=eIjjS2M4Wxg', '', 'being sports 12.png', 2, 10, 2),
                    (6, 'Bein Sports 2 HD', 'https://www.youtube.com/watch?v=example2', '', 'bein2.png', 2, 8, 2),
                    (7, 'Bein Sports 3 HD', 'https://www.youtube.com/watch?v=example3', '', 'bein3.png', 2, 7, 2),
                    (8, 'Nickelodeon Arabia', 'https://www.youtube.com/watch?v=oQCOQmshmS', '', 'logo nickelodeon.jpg', 3, 12, 3),
                    (9, 'Cartoon Network', 'https://www.youtube.com/watch?v=example4', '', 'cartoon_network.png', 3, 15, 4),
                    (10, 'Disney Channel', 'https://www.youtube.com/watch?v=example5', '', 'disney.png', 3, 18, 4),
                    (11, 'Al Jazeera', 'https://www.youtube.com/watch?v=example6', '', 'aljazeera.png', 4, 20, 5),
                    (12, 'BBC Arabic', 'https://www.youtube.com/watch?v=example7', '', 'bbc.png', 4, 15, 4),
                    (13, 'France 24', 'https://www.youtube.com/watch?v=example8', '', 'france24.png', 4, 12, 3),
                    (14, 'MBC 1', 'https://www.youtube.com/watch?v=example9', '', 'mbc1.png', 5, 10, 3),
                    (15, 'MBC Drama', 'https://www.youtube.com/watch?v=example10', '', 'mbcdrama.png', 5, 14, 4),
                    (16, 'Dubai One', 'https://www.youtube.com/watch?v=example11', '', 'dubai.png', 5, 8, 2),
                    (17, 'Rotana Music', 'https://www.youtube.com/watch?v=example12', '', 'rotana.png', 6, 20, 5),
                    (18, 'Mazzika', 'https://www.youtube.com/watch?v=example13', '', 'mazzika.png', 6, 18, 4),
                    (19, 'MTV Arabia', 'https://www.youtube.com/watch?v=example14', '', 'mtv.png', 6, 12, 3),
                    (20, 'National Geographic', 'https://www.youtube.com/watch?v=example15', '', 'natgeo.png', 7, 25, 6),
                    (21, 'Discovery Channel', 'https://www.youtube.com/watch?v=example16', '', 'discovery.png', 7, 22, 5),
                    (22, 'History Channel', 'https://www.youtube.com/watch?v=example17', '', 'history.png', 7, 18, 4)");
                echo "<p class='success'>✓ IPTV tables created with 7 categories and 22 channels</p>";

                // Forum
                echo "<h3>Setting up Forum...</h3>";
                $pdo->exec("CREATE TABLE IF NOT EXISTS `forum` (`id` int(10) NOT NULL AUTO_INCREMENT, `title` varchar(30) NOT NULL, `descrep` varchar(500) NOT NULL, `username` varchar(30) NOT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $pdo->exec("CREATE TABLE IF NOT EXISTS `reponses` (`id` int(11) NOT NULL AUTO_INCREMENT, `username` varchar(50) DEFAULT NULL, `rep` varchar(500) DEFAULT NULL, `id_forum` int(11) DEFAULT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $pdo->exec("INSERT IGNORE INTO `forum` (`id`, `title`, `descrep`, `username`) VALUES (1, 'Welcome to Streamtopia!', 'This is the first topic in our community.', 'Admin')");
                echo "<p class='success'>✓ Forum tables created and seeded</p>";

                // Reclamations
                echo "<h3>Setting up Reclamations...</h3>";
                $pdo->exec("CREATE TABLE IF NOT EXISTS `reclamation` (`idrec` int(11) NOT NULL AUTO_INCREMENT, `numrec` int(11) NOT NULL, `titrerec` varchar(20) NOT NULL, `description` varchar(50) NOT NULL, `iduser` int(11) NOT NULL, `status` varchar(10) NOT NULL, PRIMARY KEY (`idrec`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                echo "<p class='success'>✓ Reclamation tables created</p>";
                
                // Verify
                $stmt = $pdo->query("SELECT COUNT(*) as count FROM accounts");
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                
                echo "<hr>";
                echo "<h2 class='success'>✅ Setup Complete!</h2>";
                echo "<p>Found {$result['count']} accounts in database</p>";
                echo "<p><strong>Test credentials:</strong></p>";
                echo "<ul>";
                echo "<li>Admin: <code>pablo</code> / <code>lotfi</code></li>";
                echo "<li>User: <code>ghof</code> / <code>ghof</code></li>";
                echo "</ul>";
                
                echo "<h3>Next Steps:</h3>";
                echo "<a href='test_db.php' class='btn'>Test Database</a>";
                echo "<a href='sign_up.php' class='btn'>Register New Admin</a>";
                echo "<a href='sign_in.html' class='btn'>Sign In</a>";
                
            } catch (PDOException $e) {
                echo "<h2 class='error'>❌ Error</h2>";
                echo "<p class='error'>" . $e->getMessage() . "</p>";
                echo "<p>Make sure XAMPP MySQL is running!</p>";
            }
            
        } else {
            ?>
            <p>This will create the required database tables for user authentication.</p>
            
            <h3>What will be created:</h3>
            <ul>
                <li><strong>accounts</strong> table - stores user information</li>
                <li><strong>abonnement</strong> table - stores subscription data</li>
                <li><strong>Test data</strong> - 3 sample users including 1 admin</li>
            </ul>
            
            <h3>Ready?</h3>
            <a href="?run=1" class="btn" style="font-size: 18px; padding: 15px 30px;">
                🚀 Click Here to Setup Database
            </a>

            <div style="margin-top: 20px; border-top: 1px dashed #ccc; padding-top: 20px;">
                <p class="error"><strong>Danger Zone:</strong> Use this to fix "weird" IDs. It will delete all current users and start over with clean IDs (1, 2, 3).</p>
                <a href="?run=1&reset=1" class="btn" style="background: #dc3545;" onclick="return confirm('ARE YOU SURE? This will delete all your current users/data and start from ID 1.');">
                    🔥 Full Clean Reset
                </a>
            </div>
            
            <hr>
            <p class="warning"><strong>Note:</strong> Make sure XAMPP MySQL is running before clicking!</p>
            <?php
        }
        ?>
    </div>
</body>
</html>


