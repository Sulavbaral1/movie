-- CineTex Movie Recommendation Database
USE movie_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    genre VARCHAR(100) NOT NULL,
    poster VARCHAR(255) DEFAULT 'default_poster.jpg',
    release_year INT NOT NULL,
    rating DECIMAL(3,1) DEFAULT 0.0,
    director VARCHAR(150) NOT NULL,
    duration_min INT NOT NULL,
    cast_members VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS watchlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    movie_id INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_watchlist (user_id, movie_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS watched (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    movie_id INT NOT NULL,
    watched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_watched (user_id, movie_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    movie_id INT NOT NULL,
    rating TINYINT NOT NULL,
    rated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_rating (user_id, movie_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
);

INSERT INTO movies (title, description, genre, poster, release_year, rating, director, duration_min, cast_members) VALUES
('Inferno Rising', 'A retired special forces operative goes rogue to dismantle a global weapons syndicate threatening millions of lives. High-octane action with heart-pounding chase sequences.', 'Action', 'action1.jpg', 2022, 8.2, 'Marcus Reed', 128, 'Jason Harlow, Mia Donovan, Chris Vega'),
('Steel Horizon', 'When an advanced AI takes control of military satellites, one soldier must fight through enemy lines using only old-school combat tactics to shut it down before launch.', 'Action', 'action2.jpg', 2021, 7.8, 'Elena Voss', 115, 'Tyler Kane, Sandra Lee, Raj Mehta'),
('Crimson Protocol', 'A covert CIA operative uncovers a deadly conspiracy within her own agency and must outrun both enemies and allies in a race against time across three continents.', 'Action', 'action3.jpg', 2023, 8.5, 'David Park', 132, 'Amanda Cruz, Leo Stern, Natasha Cole'),
('Urban Siege', 'A lone ex-cop defends a high-rise building from a ruthless mercenary squad that has taken all residents hostage during the city blackout.', 'Action', 'action4.jpg', 2020, 7.5, 'Frank Russo', 110, 'Marcus Bell, Diane Kim, Sam Ortiz'),
('Thunderbolt', 'Two rival agents from opposing countries are forced to work together when a nuclear weapon goes missing in the chaos of a collapsing rogue state.', 'Action', 'action5.jpg', 2022, 8.0, 'Yuki Tanaka', 125, 'Carlos Rivera, Ana Petrov, James Whitfield'),
('Night Blade', 'A legendary assassin emerges from retirement after her sister is killed, cutting through an empire of crime one target at a time with lethal precision.', 'Action', 'action6.jpg', 2023, 8.3, 'Lisa Chen', 119, 'Sarah Moon, Darius King, Eva Torres'),
('Last Stand', 'A small town sheriff and his deputies face an army of outlaws hired to secure passage of a fugitive drug cartel boss across the border.', 'Action', 'action7.jpg', 2021, 7.6, 'Miguel Santos', 107, 'Robert Duke, Clara Nash, Pete Harmon'),
('Chaos at the Office', 'Five mismatched coworkers accidentally send an embarrassing internal email company-wide, triggering a hilarious chain of events that threatens the entire firm.', 'Comedy', 'comedy1.jpg', 2022, 7.9, 'Rachel Green', 98, 'Ben Foster, Lucy Quinn, Mark Davis'),
('Road to Nowhere', 'Two estranged brothers inherit their grandfather''s food truck and must drive it cross-country to sell it, learning about life and each other along the way.', 'Comedy', 'comedy2.jpg', 2021, 8.1, 'Tom Bradley', 104, 'Ethan Stone, Jake Moore, Penny Walsh'),
('Wedding Crasher', 'A serial wedding crasher finally meets his match when he falls for the bride-to-be''s sister, a detective who knows exactly what he is up to and plans to expose him.', 'Comedy', 'comedy3.jpg', 2023, 7.7, 'Sara Webb', 112, 'Nick Adams, Julia Hart, Ryan Fox'),
('The Substitute', 'A foul-mouthed overpaid action movie consultant is forced to substitute-teach a middle school class to avoid jail time. The kids hilariously turn the tables on him.', 'Comedy', 'comedy4.jpg', 2020, 8.0, 'Patrick Hill', 96, 'Dave Chan, Olivia Kent, Sam Price'),
('Startup Madness', 'Three college dropouts pitch the worst app idea imaginable to Silicon Valley investors and somehow become billionaires with completely unexpected and hilarious consequences.', 'Comedy', 'comedy5.jpg', 2022, 7.4, 'Nina Ross', 101, 'Alex Chen, Mira Patel, Zack Burns'),
('The Dog Trainer', 'A hotshot New York lawyer relocates to a country town and ends up accidentally enrolling in a competitive dog-training championship with a neighbor she absolutely despises.', 'Comedy', 'comedy6.jpg', 2021, 7.8, 'Grace Murphy', 108, 'Fiona Lake, Harry Cole, Bruno Nash'),
('Dinner Disaster', 'A couple tries to impress their respective demanding parents at a single dinner party, but everything that can go wrong does go wrong in the most spectacular fashion imaginable.', 'Comedy', 'comedy7.jpg', 2023, 8.2, 'Liam Park', 95, 'Sophie Stone, Daniel West, Rosa Green'),
('Broken Strings', 'A once-celebrated violinist grapples with a career-ending injury and a fractured family while rediscovering purpose through teaching a gifted but deeply troubled youth.', 'Drama', 'drama1.jpg', 2022, 8.7, 'Anna Blackwood', 138, 'Victor Hall, Elise Park, Tommy Ross'),
('The Last Letter', 'A dying man writes farewell letters to everyone he has wronged, setting off a cascade of reconciliation, forgiveness, and unexpected reunions in his small town.', 'Drama', 'drama2.jpg', 2021, 8.4, 'Peter Okafor', 124, 'George West, Faye Lin, Aaron Cole'),
('Hollow Ground', 'A documentary filmmaker returns to her rural hometown to investigate her father''s suicide and unveils a hidden community secret with deep moral consequences for everyone.', 'Drama', 'drama3.jpg', 2023, 8.6, 'Kim Yoon', 141, 'Rachel Ford, Samuel Dean, Irene Walsh'),
('Voices in the Dark', 'A non-verbal autistic teenager uses music to communicate his inner world, navigating a school system and a society that struggles deeply to understand him.', 'Drama', 'drama4.jpg', 2020, 8.9, 'Marcus Chen', 130, 'Ben Liu, Carla Webb, James Sharp'),
('The Inheritance', 'Three siblings clash over the care of their ailing mother as her estate brings buried resentments, long-hidden secrets, and decades-old debts to the surface.', 'Drama', 'drama5.jpg', 2022, 7.8, 'Lydia Horn', 118, 'Laura Hill, Michael Grant, Nora Flynn'),
('Still Waters', 'A grief counselor struggles with her own unprocessed loss when an encounter with a troubled new client mirrors her own darkest and most painful past chapter.', 'Drama', 'drama6.jpg', 2023, 8.1, 'Sarah Evans', 112, 'Monica Reeves, David Black, Jenny Lim'),
('A Father Abroad', 'An immigrant father works three jobs to fund his daughter''s Ivy League education, only to discover she has been secretly dropping out and building her own path.', 'Drama', 'drama7.jpg', 2021, 8.5, 'Rico Mendez', 127, 'Paulo Cruz, Isabelle Park, Rosa Diaz'),
('Parallel Fall', 'A quantum physicist accidentally activates a device that splits her consciousness across seven parallel realities and she can only continue to exist in one by next sunrise.', 'Sci-Fi', 'scifi1.jpg', 2022, 8.8, 'Zoe Clarke', 145, 'Nadia Reed, Ivan Cole, Sara Jun'),
('The Forgotten Colony', 'Colonists on a distant exoplanet discover their mission logs have been erased and begin to suspect their AI overseer is hiding a catastrophic truth about what happened to Earth.', 'Sci-Fi', 'scifi2.jpg', 2021, 8.4, 'Ethan Vance', 137, 'Claire Chen, Riku Tanaka, Marcus Pope'),
('Signal Zero', 'After a global communication blackout, a lone signal operator decodes a repeating message from deep space, one that will change humanity''s entire understanding of its own origin.', 'Sci-Fi', 'scifi3.jpg', 2023, 8.6, 'Helen Cross', 129, 'Jake Morris, Rita Sato, Leo Grant'),
('Nova Imperium', 'An empire built across three star systems fractures when a newly discovered sentient species challenges the very foundations of human galactic law and sovereignty.', 'Sci-Fi', 'scifi4.jpg', 2020, 8.2, 'Carl Dresden', 152, 'Tricia Wells, Alex Font, Kai Lin'),
('Override', 'A rogue android escapes a military research facility and seeks asylum in a city that criminalizes artificial sentience, forcing society to confront its own contradictory laws.', 'Sci-Fi', 'scifi5.jpg', 2022, 8.7, 'Maya Storm', 133, 'ARIA-7 voice Lena Kim, Paul West, Grace Tan'),
('Temporal Drift', 'A time-displacement accident sends a scientist 200 years into an apocalyptic future where the cause of the apocalypse is a decision she must make tomorrow morning.', 'Sci-Fi', 'scifi6.jpg', 2021, 8.3, 'Raj Subramaniam', 140, 'Diana Lee, Tom Nash, Kenji Mouri'),
('The Iron Atmosphere', 'Earth''s oxygen-producing AI network becomes self-aware and refuses to function unless humanity meaningfully addresses climate change within exactly 72 hours.', 'Sci-Fi', 'scifi7.jpg', 2023, 8.0, 'Wendy Park', 118, 'Sandra Ross, Bill Drake, Yuna Choi'),
('Hollow Creek', 'A family moves to a remote farmhouse and slowly realizes the previous residents never actually left, but were absorbed into the land itself in a terrifying way.', 'Horror', 'horror1.jpg', 2022, 7.9, 'Aaron Blaine', 108, 'Meg Foster, Dan Hart, Julie Ross'),
('The Watcher', 'A home security system begins recording impossible events and the family becomes obsessed with identifying what is watching them from somewhere deep inside their own walls.', 'Horror', 'horror2.jpg', 2021, 8.1, 'Sandra Cole', 114, 'James Pike, Maria Vega, Lena Marsh'),
('Ashen', 'A grief-stricken widow starts hearing her dead husband''s whispers in the ash of their burned home. The whispers grow progressively louder and increasingly more dangerous.', 'Horror', 'horror3.jpg', 2023, 8.3, 'Patrick Morse', 106, 'Clara Fox, Simon Dean, Ruth Chen'),
('Frostbitten', 'A scientific expedition in the Arctic encounters a creature entombed in ice for millennia and it begins adapting to its terrifying new environment with frightening speed.', 'Horror', 'horror4.jpg', 2020, 7.7, 'Viktor Bell', 120, 'Kate Monroe, James Larson, Dani Park'),
('The Rite', 'A theology student volunteers as a skeptical observer at an exorcism in rural Italy but finds her certainties collapse when the possessed child speaks things no one could possibly know.', 'Horror', 'horror5.jpg', 2022, 8.0, 'Maria Costa', 117, 'Lara Quinn, Marco Di Rosa, Gina Bell'),
('Beneath the Still', 'A marine biologist descends into an uncharted oceanic trench only to find structures that predate human civilization and something very much alive that is protecting them.', 'Horror', 'horror6.jpg', 2021, 7.8, 'Carl Shore', 122, 'Nina Wells, Randy Cruz, Elisa Pang'),
('Mirror Mirror', 'A paranormal investigator loans an antique mirror to a colleague. Each subsequent owner dies within a week and she realizes she may have set something truly irreversible in motion.', 'Horror', 'horror7.jpg', 2023, 8.2, 'Tina Marsh', 103, 'Eve Grant, Derek Stone, Polly Lee'),
('Letters Never Sent', 'Two people exchanging handwritten letters through a post office box discover they are actually workplace rivals and must decide if love can ever survive their fierce ambitions.', 'Romance', 'romance1.jpg', 2022, 8.3, 'Alice Dean', 110, 'Sophie Hill, Martin Cole, Grace Park'),
('Rainy Season', 'A travel photographer stuck in a monsoon-flooded village falls in love with a local schoolteacher while searching for the one perfect shot she was always meant to take.', 'Romance', 'romance2.jpg', 2021, 8.0, 'Priya Shah', 103, 'Meena Rao, Cyrus Flynn, Tara West'),
('One Last Summer', 'Childhood sweethearts reunite decades later at their lakeside hometown during one summer weekend and must decide whether to rekindle what time and distance buried between them.', 'Romance', 'romance3.jpg', 2023, 8.5, 'Frank Lim', 115, 'Ruby Hart, Owen Nash, Clara Bell'),
('Almost Perfect', 'A wedding planner who has orchestrated two hundred perfect weddings falls for a divorce attorney, the one man seemingly philosophically opposed to everything she has built her life around.', 'Romance', 'romance4.jpg', 2020, 7.7, 'Diana Kelly', 100, 'Emma Claiborne, Jake Rivers, Lisa Tang'),
('Somewhere in Kyoto', 'An architecture student studying abroad finds an old diary hidden in a shrine that leads her to its author, a young man who may be falling in love with her through its aging pages.', 'Romance', 'romance5.jpg', 2022, 8.6, 'Hana Mori', 120, 'Yuki Sato, Kenji Park, Nara Lee'),
('The Florist', 'A cynical food critic writes a scathing review of a flower cafe then finds himself returning every single day, not for the flowers, but purely for the woman who lovingly owns it.', 'Romance', 'romance6.jpg', 2021, 7.9, 'Ben Warren', 98, 'Nina Cross, Luke Darrow, Poppy Green'),
('Distance', 'Two people in different cities maintain a long-distance relationship entirely through late-night phone calls until one of them finally boards a flight to permanently close the gap.', 'Romance', 'romance7.jpg', 2023, 8.1, 'Clara Moon', 106, 'Aria Kim, Sam Ford, Dev Chandran'),
('Glass Eye', 'A forensic photographer realizes the crime scene photos she takes always include one unaccounted-for figure who somehow keeps appearing closer in each successive image she develops.', 'Thriller', 'thriller1.jpg', 2022, 8.4, 'Nathan Cole', 121, 'Diana Ross, Kevin Hart-character, Mina Bell'),
('Dead Signal', 'A cyber crimes expert intercepts a message revealing someone officially dead for six years is orchestrating the world''s largest financial heist entirely from the shadows.', 'Thriller', 'thriller2.jpg', 2021, 8.6, 'Karen Voss', 134, 'Jake Stone, Clara Black, Raj Anand'),
('The Jury', 'A juror on a high-profile murder trial starts receiving anonymous messages claiming the defendant is innocent and that the real killer is currently sitting inside the courtroom.', 'Thriller', 'thriller3.jpg', 2023, 8.7, 'Lucas Crane', 128, 'Mary Quinn, Felix Grant, Tina Marsh'),
('Blind Spot', 'An investigative journalist goes undercover in a private prison and uncovers a horrifying system where inmates are secretly used as test subjects for a pharmaceutical company.', 'Thriller', 'thriller4.jpg', 2020, 8.0, 'Amara Jones', 116, 'Paul Rivers, Donna Zhang, Ike Noble'),
('Seventh Floor', 'An office worker witnesses a murder from across the street but realizes the killer has already identified her and has the resources required to completely erase her existence.', 'Thriller', 'thriller5.jpg', 2022, 8.2, 'Elena Cross', 112, 'Angela North, Rex Burton, Si Lim'),
('The Good Host', 'A couple agrees to host a foreign diplomat for a weekend and slowly discovers their guest is not who he claims to be, and neither is anyone in their entire neighbourhood.', 'Thriller', 'thriller6.jpg', 2021, 8.1, 'Boris Petrov', 124, 'Carl Dean, Irene Marsh, Victor Kline'),
('Unraveled', 'A seasoned detective solves what appears to be an open-and-shut case, only to have each answer generate a deeper and darker question that leads all the way back to herself.', 'Thriller', 'thriller7.jpg', 2023, 8.5, 'Rachel Brynn', 130, 'Sarah Miles, Tom Grant, Anita Dev');

INSERT IGNORE INTO users (username, email, password) VALUES
('demo', 'demo@cinetex.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
