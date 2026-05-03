DROP DATABASE IF EXISTS dda_college;
CREATE DATABASE dda_college;

USE dda_college;

CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(32) NOT NULL,
    email VARCHAR(128) NOT NULL,
    password VARCHAR(60) NOT NULL,
    is_admin BOOLEAN NOT NULL DEFAULT FALSE,
    date_joined DATETIME NOT NULL DEFAULT NOW()
);

CREATE TABLE posts (
    post_id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(128) NOT NULL,
    body TEXT NOT NULL,
    date_published DATETIME NOT NULL DEFAULT NOW(),
    user_id INT NOT NULL,

    FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
);

CREATE TABLE comments (
    comment_id INT PRIMARY KEY AUTO_INCREMENT,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    parent_comment_id INT NULL,
    comment_text TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT NOW(),

    FOREIGN KEY (post_id)
        REFERENCES posts(post_id)
        ON DELETE CASCADE,
    FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE,
    FOREIGN KEY (parent_comment_id)
        REFERENCES comments(comment_id)
        ON DELETE CASCADE
);

CREATE TABLE absences (
    absence_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    date DATE NOT NULL,
    reason VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT NOW(),

    FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
);

INSERT INTO users 
    (username, email, password, is_admin, date_joined)
VALUES
    ("Admin", "1946618@dundeeandangus.ac.uk", "$2y$10$l9MGgg8x9jPQR7X9SkMjROabqr0.zDEhD5w0/14dAZke5S.q1KNsW", TRUE, "2026-01-04 09:15:30"),
    ("Alex", "alex@gmail.com", "$2y$10$3NGnd4ExcFxxKw0AcZGirOBwVPYcmS/HQzE1dioAL8Pgo8kNkf4pW", FALSE, "2026-03-27 17:24:57"),
    ("Toby", "toby@gmail.com", "$2y$10$cWhMcjO6TCYcZybP5C6YrOqRw4WgrzBlG6tPl57xP9hVXbqoQh2HO", FALSE, "2026-04-10 11:02:12"),
    ("Lewis", "lewis@gmail.com", "$2y$10$3kVpwrEcOy439dkdA8kYquOLj720KkruAqgBv99dVb3ghwTyEP/ne", FALSE, "2026-04-01 10:00:00"),
    ("Greg", "greg@gmail.com", "$2y$10$pIVM186rzdzTBUJCW6nL3.89Vs9nbzfI6/cNWcBZQXUaaT3hXlsT6", FALSE, "2026-04-01 10:00:00"),
    ("Adam", "adam@gmail.com", "$2y$10$gjZXo615ZppSmr.9vbL/Ue.5bzeeYAj.R1SmMlfYXm7qpcIeIWAFm", FALSE, "2026-04-01 10:00:00");

INSERT INTO posts
    (title, body, date_published, user_id)
VALUES
    ("Canteen Food: Is that supposed to move?", 
    "I swear the 'beef' burger I had today winked at me. Either the food is alive or the kitchen staff have discovered necromancy. 
    The chips were cold, the salad was sad, and the gravy had a skin on it thick enough to laminate. 
    For £4.50 I expect something that doesn't trigger my fight-or-flight response. 
    Does anyone actually know what the 'daily special' is? Last week it was 'orange sludge with rice' – nobody could identify the meat (or vegetable?). 
    The only safe option is the packaged sandwich, and even those are starting to taste like cardboard that's been lightly insulted. 
    Someone please tell me there's a secret microwave in the library.", 
    "2026-04-01 12:30:00", 2),
    ("Mr. Henderson's homework load is CRIMINAL", 
    "I'm convinced Mr. Henderson (Networking Fundamentals) thinks we have no other classes. 
    Last week he assigned 4 lab reports, a 20-page reading, and a group project milestone – all due on the same Monday. 
    When someone asked for an extension, he laughed. Actually laughed. Then said 'welcome to the real world'. 
    The real world doesn't have 3 other modules with their own deadlines, Dave. 
    Also, his slides are just screenshots of Wikipedia. I'm not even joking. 
    Anyone else in his 9am Wednesday class? I swear the room smells of despair and old coffee. 
    Should we collectively complain to the head of department?", 
    "2026-04-02 20:15:00", 4),
    ("Library has 10 outlets for 500 students – do the math", 
    "I've been here since 8am and I've watched four people physically fight over the one working outlet near the window. 
    The ones on floor 2 are all 'decorative' – they don't output any power. Floor 3's outlets spark when you plug in. 
    Floor 1 has exactly three, but they're all next to the noisy group study area where a bunch of business students play music without headphones. 
    I'm currently sitting on the floor in the aisle between shelves, using a 6-way extension cord I brought from home (god bless my mum). 
    The library spent £10k on new self-service kiosks but can't install a few USB ports? 
    Anyone know a secret spot with guaranteed power? I'll trade you my leftover canteen cookie.", 
    "2026-04-03 09:45:00", 3),
    ("Parking on campus: a rant from my car (which is still in the queue)", 
    "I arrived at 8:15am. It's now 9:02am. I have missed my entire first lecture. 
    The car park is full. Not 'almost full' – FULL. People are parking on grass verges, in disabled bays without badges, and I saw one guy leave his car in the middle of the roundabout. 
    The new 'pay-by-phone' system is broken half the time, and the fine for parking without a ticket is £60 – more than my weekly budget for food. 
    Meanwhile, staff have their own dedicated lot that's always half empty. I counted. 
    Is there ANY alternative? The bus from town takes 45 minutes and smells of wet dog. 
    Honestly thinking of buying a horse. Horses don't need a parking permit, right?", 
    "2026-04-04 08:55:00", 5),
    ("Unpopular opinion: Database Design is the best module this year", 
    "I know everyone complains about SQL and normalization, but Dr. Patterson actually makes it interesting. 
    She uses memes in her slides. She gave us a bonus point for finding a 'SELECT * FROM' joke. 
    The labs are well structured, the coursework feedback is detailed and helpful, and she stays after class to help anyone who's stuck. 
    Plus, the final project is building a real forum database – which is literally what we're using right now. 
    If you're struggling, go to her office hours. She'll explain foreign keys until you dream about them. 
    Big shoutout to the best lecturer at this college. Anyone else love the module, or am I alone on this hill?", 
    "2026-04-05 14:30:00", 2),
    ("Group projects are just solo projects with extra steps", 
    "Our 'team' of four has turned into me doing everything while the other three send 'looks good!' messages in the WhatsApp group at 11pm. 
    One member hasn't replied in two weeks. Another changed his name in the group chat to 'No Show' as a joke – except he actually doesn't show up. 
    The third promised to do the introduction and submitted a single sentence: 'This is the intro.' 
    The deadline is Friday and I've rewritten three people's sections. 
    I'm exhausted. I've considered faking my own death but that feels like a lot of paperwork. 
    How do you deal with useless teammates? Should I rat them out to the lecturer? 
    Signed, Someone who needs a nap and a hug.", 
    "2026-04-06 22:00:00", 6),
    ("Exam season is destroying my will to live", 
    "I have three finals in four days next week. I've eaten nothing but instant noodles and energy drinks. My sleep schedule is 'whenever I pass out'. 
    Does anyone actually have a study method that works? I've tried flashcards, notes, videos, praying to obscure deities. 
    Also, why do all exams fall on the same week? Is it a secret conspiracy to watch us suffer? 
    Send help or pizza. Preferably both.", 
    "2026-04-07 19:30:00", 3),
    ("Where can I nap between classes? Need a covert spot", 
    "Sometimes my 2-hour gap is just too long to stay awake. The library chairs are uncomfortable, the common room is loud, and I once tried the grass but a bird pooped on me. 
    Does anyone know a quiet, semi-hidden corner where I can curl up for 20 minutes without being judged? 
    I'm not asking for a bed, just a bench that isn't in direct sunlight or next to a vending machine that hums.", 
    "2026-04-08 11:15:00", 5),
    ("Ms. Chen (Mathematics) is a national treasure", 
    "Honestly, where did they find her? She explains calculus like she's telling a story. She gives partial credit on tests. She brought cookies to our 8am lecture. 
    I used to hate math. Now I look forward to it. 
    If you have a chance to take her class, do it. Also, she once stayed 45 minutes after class to help me with integration. 
    Protect this woman at all costs.", 
    "2026-04-09 09:45:00", 2),
    ("Landlord tried to charge me for 'wall damage' that was there when I moved in", 
    "I took photos. I have a signed inventory. And he's still withholding my deposit. 
    Landlord is a guy named Barry who drives a white van and once fixed our boiler with duct tape. 
    Any advice? The student union seems useless. Small claims court? Public shaming? 
    Also, has anyone else had mould in their flat? Our bathroom ceiling looks like a science experiment.", 
    "2026-04-10 18:00:00", 6),
    ("Join the Gaming Society! We have LAN parties and free pizza (sometimes)", 
    "Just wanted to give a shoutout to the Gaming Society. We meet every Thursday 6-9pm in the media lab. 
    We've got Smash Bros, Mario Kart, League, Valorant, and even board games if you're old school. 
    Next week is a charity tournament for mental health. Entry is £2, winner gets a trophy made from an old graphics card. 
    Come say hi – we don't bite (unless you play Teemo top lane).", 
    "2026-04-11 14:20:00", 3),
    ("Campus WiFi: 'Connected, no internet' – the story of my life", 
    "I'm trying to submit an assignment due in 30 minutes. The WiFi keeps dropping. Eduroam asks for my password every 5 seconds. 
    I've tried forgetting the network, restarting my laptop, sacrificing a USB cable to the IT gods. 
    Does anyone have a secret trick? Or should I just hotspot from my phone and cry? 
    IT helpdesk said 'have you tried turning it off and on again' – I swear I almost threw my laptop out the window.", 
    "2026-04-12 10:30:00", 4),
    ("Tell me your best 'lazy teammate got what they deserved' story", 
    "Need some catharsis. My group partner contributed nothing, then had the audacity to put his name on the final submission. 
    I'm thinking of removing his name and telling the lecturer. 
    What's the pettiest thing you've done to a freeloader? 
    One friend told me he 'accidentally' submitted the wrong version with their teammate's name spelled wrong. 
    Give me ideas. I'm feeling spicy.", 
    "2026-04-13 16:45:00", 2),
    ("Feeling burnt out? You're not alone.", 
    "Just a reminder that it's okay to struggle. This semester has been brutal. 
    I've seen posts about people crying in the library bathroom (no judgement, I've been there). 
    The college offers free counselling. I tried it – it actually helps. 
    Also, if you need someone to talk to, my DMs are open. We can complain about deadlines together. 
    Take a break. Drink water. You're more important than a grade.", 
    "2026-04-14 21:00:00", 4),
    ("£1.50 for a KitKat that never came. Who do I sue?", 
    "This is the third time. I press B4, it shows '£1.50', I insert coins, the machine whirs... then nothing. 
    I've tried shaking it (gently), unplugging it (security guard yelled at me), and asking it nicely (no response). 
    There's a phone number on the machine but it's disconnected. 
    Am I doomed to a life of unpaid snack debts? 
    Anyone else have revenge fantasies involving a crowbar?", 
    "2026-04-15 08:15:00", 3),
    ("There's a guy in the silent zone taking calls on speaker. Should I intervene?", 
    "I'm in the 'silent study' area. A dude is literally on a video call with his mum, laughing loudly. 
    Someone shushed him and he said 'it's fine, my mum doesn't mind'. 
    Do I confront him? Leave a passive-aggressive note? Join the call and tell his mum he's failing? 
    What's the etiquette here? I'm going insane.", 
    "2026-04-16 12:00:00", 4),
    ("Where can I get a decent meal for under £5?", 
    "Canteen is trash. The sandwich shop is £4 for a sad tuna baguette. 
    I've discovered the bakery on High Street – a pasty for £1.80 and a cookie for 80p. 
    Any other hidden gems? I'm willing to walk 15 minutes for edible food. 
    Also, does the Greggs do student discount? Asking for a starving friend.", 
    "2026-04-17 17:30:00", 5),
    ("Dr. Reeves just told us 'if you can't handle the workload, drop out'", 
    "In front of the whole lecture. A girl asked for an extension because her grandmother died. He said 'deadlines don't care about your feelings'. 
    I've never wanted to throw a chair more. 
    How is this allowed? Should we report him? 
    His module already has a 40% fail rate. He brags about it. 
    I'm genuinely angry.", 
    "2026-04-18 11:20:00", 6),
    ("Anyone else terrified about life after college?", 
    "I graduate in two months. No job lined up. My degree feels useless. My parents keep asking 'so what's the plan?' 
    I don't have a plan. I have anxiety and a student overdraft. 
    Is anyone else in the same boat? 
    Maybe we can start a support group. Or a commune. Or just cry together.", 
    "2026-04-19 09:00:00", 2),
    ("Who keeps leaving half-full coffee cups in the computer lab?", 
    "Every morning, there are like 15 abandoned cups. Some have mould. Some have unknown liquid. 
    There's a bin three feet away. THREE FEET. 
    Are people actively trying to summon a pestilence? 
    I'm considering becoming a vigilante and taking photos of offenders. 
    Rant over. But seriously, clean up after yourselves.", 
    "2026-04-20 13:45:00", 3),
    ("Best student jobs on/near campus?", 
    "I need money for rent and instant noodles. The bar on Union Street is hiring, but I have zero bartending experience. 
    Library jobs seem competitive. Anyone work at the campus Starbucks? Is it soul-crushing? 
    I'll do almost anything except cold call people. 
    Tips appreciated. My bank account is crying.", 
    "2026-04-21 15:10:00", 4),
    ("Come touch grass with the Hiking Club!", 
    "Every Saturday we go to the hills. It's free, it's fun, and you get to see sunlight (rare for CS students). 
    This weekend: a 5-mile coastal walk. Bring water and snacks. 
    We also do pub trips afterward. 
    No experience needed. Just don't complain the whole way. 
    DM me for the WhatsApp group. Let's escape the library together.", 
    "2026-04-22 19:00:00", 5),
    ("Why does the library printer only break during finals week?", 
    "It's like clockwork. Monday of finals week: 'Paper jam' error despite no paper jam. Then 'out of toner' after IT just refilled it. 
    I spent 45 minutes trying to print a 10-page essay. 
    The printer on floor 2 has a sticky note that says 'please use other printers' – been there for 6 months. 
    Is there a single reliable printer on this campus? I'll pay in exposure.", 
    "2026-04-23 10:00:00", 5),
    ("Has anyone successfully dated someone from their class without it getting awkward?", 
    "We're in a group project together. We get coffee sometimes. I think there's a vibe. 
    But if it goes wrong, we're stuck until December. 
    Horror stories? Success stories? 
    I need advice before I embarrass myself.", 
    "2026-04-24 20:30:00", 6),
    ("Who decided 8am lectures were a good idea? I want names.", 
    "I live 40 minutes away. I have to wake up at 6am. It's dark. It's cold. My brain doesn't work until 10am. 
    Attendance is mandatory or I lose marks. 
    I've fallen asleep in class and drooled on my notebook. 
    Petition to ban any class before 10am. Who's with me?", 
    "2026-04-25 07:45:00", 2),
    ("Just wanted to say thanks – this forum got me through college", 
    "I'm graduating next week. I joined this forum as a lost first-year. You guys helped me with SQL, gave me canteen warnings, and made me laugh when I wanted to cry. 
    Special shoutout to Admin for actually listening. 
    To everyone still struggling: you'll make it. One day you'll look back and miss these chaotic times. 
    Maybe. 
    Anyway, keep shitposting. And never trust the mystery meat.", 
    "2026-04-25 16:00:00", 6);

INSERT INTO comments
    (post_id, user_id, parent_comment_id, comment_text, created_at)
VALUES
    (1, 3, NULL, "Once found a hair in my lasagne. The hair was longer than my arm.", "2026-04-01 13:15:00"),
    (1, 4, NULL, "The orange sludge actually had a label last week. It said 'Thai curry'. I think that was optimistic.", "2026-04-01 14:02:00"),
    (1, 5, NULL, "Pro tip: the toastie machine in the common room is your friend. Bring your own cheese.", "2026-04-01 10:45:00"),
    (2, 2, NULL, "I'm in that 9am class! I literally fell asleep last week and he didn't notice. Or care.", "2026-04-02 21:00:00"),
    (2, 6, NULL, "He marked my lab report 0 because I 'used the wrong font'. THE RUBRIC DIDN'T SPECIFY FONT.", "2026-04-02 08:30:00"),
    (2, 4, NULL, "I dropped his module after week 3. Best decision of my academic career.", "2026-04-02 11:00:00"),
    (3, 5, NULL, "Floor 4, far corner, behind the law section. There's one working outlet behind the big philosophy bookshelf. Don't tell everyone.", "2026-04-03 10:30:00"),
    (3, 2, NULL, "I saw someone plug a 10-way extension into the only working outlet. Absolute power move.", "2026-04-03 09:15:00"),
    (3, 3, NULL, "The group study area should be renamed 'TikTok audition room' honestly", "2026-04-03 19:20:00"),
    (4, 2, NULL, "I started cycling. My thighs hate me but at least I'm not paying £60 fines.", "2026-04-04 10:00:00"),
    (4, 4, NULL, "The horse idea is underrated. No tax, no MOT, and you can ride it into the lecture hall.", "2026-04-04 08:20:00"),
    (4, 3, NULL, "Parking at the retail park and walking is the meta. Just don't get caught.", "2026-04-04 14:00:00"),
    (5, 2, NULL, "Dr. Patterson is an angel. She explained joins to me three times and never made me feel stupid.", "2026-04-05 15:30:00"),
    (5, 4, NULL, "Hard agree. The coursework actually feels useful, not just busywork.", "2026-04-05 10:00:00"),
    (5, 6, NULL, "I used to hate databases. Now I dream in SELECT statements. Help.", "2026-04-05 19:45:00"),
    (5, 3, NULL, "The meme slides are the only reason I attend lectures.", "2026-04-05 09:45:00"),
    (6, 3, NULL, "I feel this in my soul. My team submitted a Google Doc with only the title and 'lol' in the comments.", "2026-04-06 09:30:00"),
    (6, 5, NULL, "Always get receipts. Screenshot the WhatsApp messages where they say 'I'll do my part' and then disappear.", "2026-04-06 14:20:00"),
    (6, 4, NULL, "Next time, assign roles in writing. And set a 'ghosting deadline' – after that, you go to the lecturer.", "2026-04-06 16:00:00"),
    (7, 4, NULL, "I survive on energy drinks and spite. You've got this.", "2026-04-07 09:30:00"),
    (7, 3, NULL, "My method: panic, cry, then hyperfocus at 2am. Works 60% of the time.", "2026-04-07 14:45:00"),
    (7, 5, NULL, "Past papers. Do them under timed conditions. It's boring but it works.", "2026-04-07 11:00:00"),
    (7, 2, NULL, "I once pulled an all-nighter and fell asleep during the exam. Don't be me.", "2026-04-07 19:20:00"),
    (8, 3, NULL, "Top floor of the library, aisle 7, behind the law books. Soft carpet.", "2026-04-08 12:30:00"),
    (8, 5, NULL, "Student union basement. There are beanbags. Shh don't tell.", "2026-04-08 15:00:00"),
    (8, 6, NULL, "I nap in my car. Luxury.", "2026-04-08 20:00:00"),
    (8, 4, NULL, "Under the stairs in the science building. Weird but warm.", "2026-04-08 08:30:00"),
    (9, 5, NULL, "She gave me a sticker for getting a derivative right. I'm 22. I love her.", "2026-04-09 14:00:00"),
    (9, 2, NULL, "Is she single? Asking for a friend. (The friend is me.)", "2026-04-09 09:45:00"),
    (9, 3, NULL, "Her office hours are chaos but she stays until everyone is helped. Respect.", "2026-04-09 16:30:00"),
    (9, 6, NULL, "I changed my major to math because of her. No regrets.", "2026-04-09 11:15:00"),
    (10, 2, NULL, "Barry the landlord? I think we had the same guy. He never fixed the heating.", "2026-04-10 19:00:00"),
    (10, 4, NULL, "Mould is a health hazard. Report him to the council. Seriously.", "2026-04-10 08:45:00"),
    (10, 5, NULL, "Name and shame on the local Facebook group. Landlords hate that.", "2026-04-10 18:30:00"),
    (10, 3, NULL, "My landlord entered without notice. I walked out of the shower. Awkward.", "2026-04-10 10:00:00"),
    (11, 3, NULL, "The last LAN party was epic. Someone brought a CRT monitor for Smash.", "2026-04-11 15:30:00"),
    (11, 5, NULL, "Do you play fighting games? I'll challenge anyone to Street Fighter.", "2026-04-11 19:45:00"),
    (11, 2, NULL, "Free pizza? Say less. I'll be there.", "2026-04-11 09:00:00"),
    (11, 6, NULL, "The board game corner is underrated. We played Catan for 4 hours.", "2026-04-11 14:20:00"),
    (12, 4, NULL, "Use your phone hotspot. It's faster than eduroam half the time.", "2026-04-12 13:30:00"),
    (12, 2, NULL, "I once submitted an assignment via Bluetooth tethering. Desperate times.", "2026-04-12 16:45:00"),
    (12, 6, NULL, "The trick: forget network, restart, sacrifice a Red Bull to the IT gods.", "2026-04-12 08:20:00"),
    (12, 5, NULL, "Library WiFi is fine. The science building is a dead zone.", "2026-04-12 12:00:00"),
    (13, 4, NULL, "I removed my teammate's name from the report and told the lecturer. He failed. No regrets.", "2026-04-13 17:00:00"),
    (13, 2, NULL, "I 'accidentally' submitted a version where his section was just 'lorem ipsum'.", "2026-04-13 19:30:00"),
    (13, 3, NULL, "I changed the font on his work to Comic Sans before submission. Petty but satisfying.", "2026-04-13 14:00:00"),
    (13, 6, NULL, "Best revenge? Do nothing. They'll fail on their own.", "2026-04-13 10:30:00"),
    (14, 3, NULL, "Thank you for this. I've been struggling and felt alone. This helped.", "2026-04-14 22:00:00"),
    (14, 5, NULL, "Counselling changed my life. It's free. Use it.", "2026-04-14 08:30:00"),
    (14, 2, NULL, "Take a day off. The deadlines will wait. Your sanity won't.", "2026-04-14 18:45:00"),
    (14, 4, NULL, "We need more posts like this. Thank you.", "2026-04-14 09:00:00"),
    (15, 5, NULL, "I once saw a guy kick the machine so hard a Snickers fell out. Not recommending it, just saying.", "2026-04-15 14:00:00"),
    (15, 3, NULL, "£1.50 for a KitKat is theft anyway. Go to the corner shop.", "2026-04-15 08:15:00"),
    (15, 6, NULL, "The machine on floor 3 ate my £2 coin. I consider it a donation to the college's 'annoy students' fund.", "2026-04-15 11:45:00"),
    (15, 2, NULL, "I called the number and a guy came and gave me two KitKats. Small victory.", "2026-04-15 09:30:00"),
    (16, 2, NULL, "Walk over and say 'excuse me, this is the silent zone'. Usually works.", "2026-04-16 12:45:00"),
    (16, 4, NULL, "I'd just move. Not worth the confrontation.", "2026-04-16 14:30:00"),
    (16, 5, NULL, "Join the call and say 'Hi mum, your son is being annoying'. Power move.", "2026-04-16 10:15:00"),
    (16, 3, NULL, "I once played loud classical music next to a talker. He got the hint.", "2026-04-16 13:45:00"),
    (17, 3, NULL, "The Chinese takeaway on Church Street does a lunch box for £4.50. Massive portion.", "2026-04-17 09:30:00"),
    (17, 5, NULL, "Co-op does reduced to clear after 7pm. I've lived on 20p sandwiches.", "2026-04-17 12:15:00"),
    (17, 2, NULL, "The kebab shop near the station does a student special: £4 for a wrap and drink.", "2026-04-17 10:00:00"),
    (17, 6, NULL, "Learn to cook. A bag of rice and frozen veg costs pennies.", "2026-04-17 14:30:00"),
    (18, 2, NULL, "Report him to the head of department. That's unacceptable.", "2026-04-18 12:30:00"),
    (18, 4, NULL, "I had him for a module. He told me 'you're not cut out for this field'. I'm now working at Google. Screw him.", "2026-04-18 15:45:00"),
    (18, 3, NULL, "Teachers like him should be fired. No empathy, no teaching.", "2026-04-18 11:00:00"),
    (18, 5, NULL, "I dropped his class and took a different module. Best decision.", "2026-04-18 08:30:00"),
    (19, 4, NULL, "Same boat. No job, no plan. We should start a podcast.", "2026-04-19 14:30:00"),
    (19, 2, NULL, "Your degree isn't useless. It shows you can commit and learn. That's valuable.", "2026-04-19 09:00:00"),
    (19, 6, NULL, "I'm taking a gap year to travel. Maybe I'll find a plan on the road.", "2026-04-19 16:45:00"),
    (19, 3, NULL, "The career centre helped me with my CV. Worth a visit.", "2026-04-19 11:15:00"),
    (20, 3, NULL, "I've started stacking them into towers as a passive-aggressive art project.", "2026-04-20 14:30:00"),
    (20, 5, NULL, "Some people are animals. It's not hard to use a bin.", "2026-04-20 17:00:00"),
    (20, 2, NULL, "I saw a cup with a sprouting potato. Biohazard.", "2026-04-20 13:20:00"),
    (20, 4, NULL, "Name and shame photos on the forum? Too far? Maybe.", "2026-04-20 10:00:00"),
    (21, 2, NULL, "Bartending is easy. They'll train you. The tips are good.", "2026-04-21 16:00:00"),
    (21, 3, NULL, "Delivery driver? You need a bike but it's flexible.", "2026-04-21 09:15:00"),
    (21, 5, NULL, "Campus Starbucks is hiring. A friend works there – gets free coffee and leftover pastries.", "2026-04-21 14:00:00"),
    (21, 6, NULL, "Tutoring first-years? If you're good at a subject, charge £15/hour.", "2026-04-21 10:30:00"),
    (22, 4, NULL, "The coastal walk last month was amazing. Saw a seal.", "2026-04-22 20:00:00"),
    (22, 2, NULL, "Do I need proper boots? I only have trainers.", "2026-04-22 12:00:00"),
    (22, 5, NULL, "Trainers are fine for easy walks. Bring a jacket though.", "2026-04-22 15:30:00"),
    (22, 3, NULL, "I'm in. I need to see sunlight before I graduate.", "2026-04-22 09:15:00"),
    (23, 3, NULL, "I've developed a phobia of paper jams. PTSD – Printer Traumatic Stress Disorder.", "2026-04-23 13:30:00"),
    (23, 5, NULL, "Print at the computer lab in the engineering building. Never fails.", "2026-04-23 09:00:00"),
    (23, 2, NULL, "The secret is to print to PDF and then go to the library desk. They have a staff printer.", "2026-04-23 14:15:00"),
    (23, 4, NULL, "I've started printing at home. £30 for a printer was worth my sanity.", "2026-04-23 11:00:00"),
    (24, 3, NULL, "Do it. You only live once. If it gets awkward, just avoid eye contact.", "2026-04-24 08:30:00"),
    (24, 5, NULL, "Went on one date, no spark. Now we just nod in lectures. Fine.", "2026-04-24 12:45:00"),
    (24, 2, NULL, "Married my lab partner. We now debug SQL together. 10/10 recommend.", "2026-04-24 17:00:00"),
    (24, 4, NULL, "Don't shit where you eat. Date outside your course.", "2026-04-24 09:30:00"),
    (25, 3, NULL, "I've stopped going. I watch the recording at 10am. Sue me.", "2026-04-25 10:30:00"),
    (25, 5, NULL, "8am lectures should be illegal under the Geneva Convention.", "2026-04-25 13:45:00"),
    (25, 2, NULL, "I live on campus and still struggle. It's not the time, it's the principle.", "2026-04-25 07:55:00"),
    (25, 6, NULL, "My 8am lecturer gave us a pop quiz once. I wrote 'I'm asleep' and got a 0.", "2026-04-25 09:20:00"),
    (26, 2, NULL, "Who's cutting onions? Good luck in the real world, friend.", "2026-04-25 16:45:00"),
    (26, 3, NULL, "This forum saved my SQL grade. Thank YOU.", "2026-04-25 18:00:00"),
    (26, 4, NULL, "Don't be a stranger. Come back and shitpost with us.", "2026-04-25 19:30:00"),
    (26, 5, NULL, "I'm not crying, you're crying. Congrats graduate!", "2026-04-25 21:15:00");