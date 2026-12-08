<?php
// ============================================
// tarifler.php - Tüm tarif verilerini içeren dosya
// Bu dosya index.php ve tarif.php tarafından kullanılır
// ============================================

$tarifler = [
    1  => [
        'ad' => 'Mercimek Çorbası',
        'aciklama' => 'Geleneksel Türk mutfağının vazgeçilmez lezzeti, sıcacık ve doyurucu.',
        'kategori' => 'Çorbalar',
        'sure' => '30 dk',
        'premium' => false,
        'resim' => 'görsel/mercimek çorbası.jpeg',
        'youtube' => 'https://www.youtube.com/embed/oc-vHHR_tRo',
        'malzemeler' => ['1.5 su bardağı kırmızı mercimek', '1 adet soğan', '1 adet havuç', '1 adet patates', '1 yemek kaşığı salça', '6 su bardağı su', '2 yemek kaşığı tereyağı', 'Tuz, karabiber, kimyon'],
        'hazirlanis' => [
            'Mercimekleri yıkayın. Soğanı, havucu ve patatesi küçük küçük doğrayın.',
            'Tencereye biraz yağ ekleyip soğanları kavurun. Salçayı ekleyip 1 dakika karıştırın.',
            'Doğranmış sebzeleri ve mercimekleri ekleyin. Üzerine 6 su bardağı su dökün.',
            'Orta ateşte yaklaşık 25 dakika, sebzeler yumuşayana kadar pişirin.',
            'Blender ile pürüzsüz hale getirin. Tuz, karabiber ve kimyon ekleyin.',
            'Ayrı bir tavada tereyağını eritip kırmızıbiberle kızdırın. Çorbanın üzerine gezdirin.'
        ]
    ],
    2  => [
        'ad' => 'Karnıyarık',
        'aciklama' => 'Kıymalı patlıcan yemeğinin en güzel ve lezzetli hali.',
        'kategori' => 'Ana Yemek',
        'sure' => '45 dk',
        'premium' => false,
        'resim' => 'görsel/karnıyarık.jpeg',
        'youtube' => 'https://www.youtube.com/embed/5J8FDPthOsw',
        'malzemeler' => ['6 adet patlıcan', '300 gr kıyma', '2 adet soğan', '3 adet domates', '2 adet sivri biber', '2 yemek kaşığı salça', 'Sıvı yağ, tuz, karabiber', 'Maydanoz'],
        'hazirlanis' => [
            'Patlıcanları alacalı soyun ve uzunlamasına yarın, tuzlu suda 15 dakika bekletin.',
            'Kızgın yağda patlıcanları kızartın ve bir tepsiye dizin.',
            'Ayrı bir tavada soğanları kavurun, kıymayı ekleyip suyunu çekene kadar pişirin.',
            'Salça, domates, biber, tuz ve karabiberi ekleyip 5 dakika daha pişirin.',
            'Patlıcanların ortasını açıp iç harcı doldurun. Üzerine domates dilimi koyun.',
            '180 derece fırında 30-35 dakika pişirin. Maydanoz ile süsleyip servis edin.'
        ]
    ],
    3  => [
        'ad' => 'Çoban Salatası',
        'aciklama' => 'Taze sebzelerle hazırlanan ferah ve klasik Türk salatası.',
        'kategori' => 'Salatalar',
        'sure' => '15 dk',
        'premium' => false,
        'resim' => 'görsel/çoban salata.jpeg',
        'youtube' => 'https://www.youtube.com/embed/kw0JYdOlGqs',
        'malzemeler' => ['4 adet domates', '3 adet salatalık', '2 adet sivri biber', '1 adet soğan', 'Maydanoz', 'Zeytinyağı', 'Limon suyu', 'Tuz'],
        'hazirlanis' => [
            'Tüm sebzeleri iyice yıkayın.',
            'Domatesleri, salatalıkları ve biberleri küçük küpler halinde doğrayın.',
            'Soğanı ince ince kıyın, maydanozu da ince kıyın.',
            'Tüm malzemeleri geniş bir kaseye alıp karıştırın.',
            'Zeytinyağı, limon suyu ve tuz ekleyerek harmanlayın. Soğuk servis edin.'
        ]
    ],
    4  => [
        'ad' => 'Pilav',
        'aciklama' => 'Tereyağlı, tane tane pirinç pilavı. Her sofraya yakışır.',
        'kategori' => 'Yan Yemek',
        'sure' => '25 dk',
        'premium' => false,
        'resim' => 'görsel/pilav.jpeg',
        'youtube' => 'https://www.youtube.com/embed/M3y39F8rMiE',
        'malzemeler' => ['2 su bardağı pirinç', '3 su bardağı sıcak su veya et suyu', '2 yemek kaşığı tereyağı', '1 yemek kaşığı sıvı yağ', '1 çay kaşığı tuz', 'İsteğe bağlı: şehriye'],
        'hazirlanis' => [
            'Pirinci bol su ile birkaç kez yıkayın, sıcak tuzlu suda 20 dakika bekletin.',
            'Tencerede tereyağı ve sıvı yağı eritin. İsterseniz şehriyeyi pembeleşene kadar kavurun.',
            'Süzülmüş pirinci ekleyip 2-3 dakika kavurun.',
            'Sıcak suyu ekleyin, tuzu ayarlayın. Kaynamaya başlayınca kısık ateşe alın.',
            'Kapağı kapalı şekilde 15-18 dakika suyunu çekene kadar pişirin.',
            'Ocağı kapatın, pilavın altına havlu koyup 10 dakika dinlendirin. Kabarık servis edin.'
        ]
    ],
    5  => [
        'ad' => 'Ezogelin Çorbası',
        'aciklama' => 'Baharatlı ve doyurucu, Türk mutfağının efsane çorbası.',
        'kategori' => 'Çorbalar',
        'sure' => '35 dk',
        'premium' => false,
        'resim' => 'görsel/ezogelin.jpeg',
        'youtube' => 'https://www.youtube.com/embed/yXRvLgxijr0',
        'malzemeler' => ['1 su bardağı kırmızı mercimek', '1/2 su bardağı bulgur', '1 adet soğan', '1 yemek kaşığı salça', '1 yemek kaşığı biber salçası', '7 su bardağı su', 'Nane, pul biber, tuz', '2 yemek kaşığı tereyağı'],
        'hazirlanis' => [
            'Mercimek ve bulguru yıkayıp süzün.',
            'Tencerede soğanı kavurun, salçaları ekleyip karıştırın.',
            'Mercimek ve bulguru ekleyin, suyu dökün. Kaynamaya başlayınca kısık ateşe alın.',
            '25-30 dakika yumuşayana kadar pişirin.',
            'Blender ile kısmen pürüz bırakarak çekin. Tuz ve baharatları ekleyin.',
            'Tereyağında nane ve pul biberi kızdırıp çorbanın üzerine gezdirerek servis edin.'
        ]
    ],
    6  => [
        'ad' => 'Menemen',
        'aciklama' => 'Domatesli yumurta, kahvaltı sofralarının parlayan yıldızı.',
        'kategori' => 'Kahvaltılık',
        'sure' => '20 dk',
        'premium' => false,
        'resim' => 'görsel/menemen.jpeg',
        'youtube' => 'https://www.youtube.com/embed/rVF9sLjjijE',
        'malzemeler' => ['4 adet yumurta', '3 adet domates', '2 adet sivri biber', '1 adet soğan', '2 yemek kaşığı sıvı yağ veya tereyağı', 'Tuz, karabiber', 'Pul biber (isteğe bağlı)'],
        'hazirlanis' => [
            'Domatesleri rendeleyin veya küçük küpler halinde doğrayın.',
            'Biberleri ve soğanı ince doğrayın.',
            'Tavada yağı kızdırın, soğan ve biberleri kavurun.',
            'Domatesleri ekleyip suyu çekene kadar pişirin.',
            'Yumurtaları kırıp üzerine ekleyin, hafifçe karıştırın. Çok fazla karıştırmayın.',
            'Tuz ve karabiber ekleyin. Yumurtalar pişince sıcak servis edin.'
        ]
    ],
    7  => [
        'ad' => 'Patates Kızartması',
        'aciklama' => 'Çıtır çıtır, altın sarısı ev yapımı patates kızartması.',
        'kategori' => 'Yan Yemek',
        'sure' => '20 dk',
        'premium' => false,
        'resim' => 'görsel/patates kızartması.jpeg',
        'youtube' => 'https://www.youtube.com/embed/FwnsOFkfFJM',
        'malzemeler' => ['5-6 adet orta boy patates', 'Kızartma yağı', 'Tuz', 'Pul biber, kekik (isteğe bağlı)'],
        'hazirlanis' => [
            'Patatesleri soyup istediğiniz şekilde kesin (çubuk veya dilim).',
            'Kestiğiniz patatesleri soğuk suda 20 dakika bekletip nişastasını giderin.',
            'Patatesleri sudan çıkarıp iyice kurulayın.',
            'Derin yağı 170 derecede kızdırın. Patatesleri 5-6 dakika ön kızartma yapın, çıkarın.',
            'Yağın ısısını 190 dereceye çıkarın. Patatesleri tekrar kızartıp altın rengini alana kadar pişirin.',
            'Yağını süzüp tuz serpin. Sıcak servis edin.'
        ]
    ],
    8  => [
        'ad' => 'Cacık',
        'aciklama' => 'Yoğurt ve salatalıkla hazırlanan ferahlatıcı meze.',
        'kategori' => 'Mezeler',
        'sure' => '10 dk',
        'premium' => false,
        'resim' => 'görsel/cacık.jpeg',
        'youtube' => 'https://www.youtube.com/embed/B6kT3t8qNiY',
        'malzemeler' => ['2 su bardağı yoğurt', '1 adet salatalık', '2 diş sarımsak', '1 yemek kaşığı kuru nane', '1 yemek kaşığı zeytinyağı', 'Tuz', '1/2 su bardağı soğuk su'],
        'hazirlanis' => [
            'Yoğurdu geniş bir kaseye alıp çırpın.',
            'Salatalığı rendeleyin veya çok küçük küpler halinde doğrayın.',
            'Sarımsakları ezin ve yoğurda ekleyin.',
            'Salatalığı, naneyi, tuzu ve zeytinyağını da ekleyin.',
            'Soğuk su ile kıvamını ayarlayın. İyice karıştırın.',
            'Buzdolabında 30 dakika dinlendirip soğuk servis edin.'
        ]
    ],
    9  => [
        'ad' => 'Sütlaç',
        'aciklama' => 'Fırında kızarmış, geleneksel Türk süt tatlısı.',
        'kategori' => 'Tatlılar',
        'sure' => '40 dk',
        'premium' => false,
        'resim' => 'görsel/sütlaç.jpeg',
        'youtube' => 'https://www.youtube.com/embed/OYjO0sX2Nvs',
        'malzemeler' => ['1 litre süt', '1/2 su bardağı pirinç', '1 su bardağı şeker', '2 yemek kaşığı nişasta', '1 paket vanilya', '1 adet yumurta sarısı (üzeri için)', 'Tarçın'],
        'hazirlanis' => [
            'Pirinci yıkayıp bol suda 2 saat bekletin, süzün.',
            'Pirinci az suyla haşlayın, yumuşayınca süzüp sütü ekleyin.',
            'Orta ateşte karıştırarak pirinç iyice yumuşayana kadar pişirin (yaklaşık 30 dakika).',
            'Şekeri, suyla açılmış nişastayı ve vanilyayı ekleyip koyulaşana kadar karıştırın.',
            'Fırın kaplarına paylaştırın. Üzerine yumurta sarısı sürün.',
            '200 derece fırında üzeri kızarana kadar (15-20 dakika) pişirin. Soğutup tarçın serpin.'
        ]
    ],
    10 => [
        'ad' => 'Domates Çorbası',
        'aciklama' => 'Kremalı ve kadifemsi, enfes domates çorbası.',
        'kategori' => 'Çorbalar',
        'sure' => '30 dk',
        'premium' => false,
        'resim' => 'görsel/domates çorbası.jpeg',
        'youtube' => 'https://www.youtube.com/embed/eN4gwemAnXo',
        'malzemeler' => ['1 kg olgun domates', '1 yemek kaşığı tereyağı', '1 yemek kaşığı un', '3 su bardağı su veya et suyu', '1/2 su bardağı krema', 'Tuz, karabiber, fesleğen', '1 yemek kaşığı şeker'],
        'hazirlanis' => [
            'Domatesleri çapraz çizip kaynar suda 1 dakika haşlayın, kabuklarını soyun.',
            'Tencerede tereyağını eritin, unu ekleyip hafifçe kavurun.',
            'Doğranmış domatesleri ekleyip 10 dakika pişirin.',
            'Suyu ekleyin, 15 dakika kaynatın. Blender ile pürüzsüz hale getirin.',
            'Kremayı, şekeri, tuz ve karabiberi ekleyin. 5 dakika daha kaynatın.',
            'Fesleğen ile süsleyip sıcak servis edin. Üzerine krema gezdirebilirsiniz.'
        ]
    ],
    // === PREMİUM TARİFLER ===
    11 => [
        'ad' => 'Kuzu Tandır',
        'aciklama' => '6 saat pişirilen kuzu incik, ağızda eriyen muhteşem lezzet.',
        'kategori' => 'Ana Yemek',
        'sure' => '6 saat',
        'premium' => true,
        'resim' => 'görsel/kuzu tandır.jpeg',
        'youtube' => 'https://www.youtube.com/embed/EYP8M-QQKD0',
        'malzemeler' => ['1.5 kg kuzu incik veya but', '3 adet soğan', '4 diş sarımsak', '3 adet domates', '2 adet patates', 'Kekik, biberiye, defne yaprağı', 'Tuz, karabiber', '2 yemek kaşığı tereyağı'],
        'hazirlanis' => [
            'Kuzu etini yıkayıp kurulayın. Tuz, karabiber, kekik ve biberiye ile ovun.',
            'Soğanları halka halka, patatesleri kalın dilimler halinde kesin.',
            'Derin bir tencere veya güveç kabına soğanları dip kısmına serin.',
            'Etleri üzerine yerleştirin. Domates, sarımsak ve defne yaprağını ekleyin.',
            'Tereyağı parçalarını üzerine dağıtın. 1 su bardağı sıcak su ekleyin.',
            'Kapağını iyice kapatıp 160 derecede 5-6 saat çok yavaş pişirin.'
        ]
    ],
    12 => [
        'ad' => 'Hünkar Beğendi',
        'aciklama' => 'Osmanlı saray mutfağından süzülen özel ve zarif bir lezzet.',
        'kategori' => 'Ana Yemek',
        'sure' => '1.5 saat',
        'premium' => true,
        'resim' => 'görsel/hünkar beğendi.jpeg',
        'youtube' => 'https://www.youtube.com/embed/q0VuKe3jHJs',
        'malzemeler' => ['500 gr kuşbaşı kuzu eti', '4 adet patlıcan', '2 yemek kaşığı tereyağı', '2 yemek kaşığı un', '2 su bardağı süt', '100 gr kaşar peyniri', '1 adet soğan', 'Tuz, karabiber'],
        'hazirlanis' => [
            'Kuzu etini tencerede soğanla birlikte kavurun. Su ekleyip yumuşayana kadar haşlayın.',
            'Patlıcanları közleyin. Kabuklarını soyup etin suyuyla ezin.',
            'Ayrı bir tencerede tereyağını eritin, unu kavurun. Yavaş yavaş sütü ekleyin.',
            'Beşamel sosuna közlenmiş patlıcanları ve rendelenmiş kaşarı ekleyin.',
            'Patlıcanlı beşameli servis tabağına yayın.',
            'Üzerine pişmiş kuzu etlerini dizin. Sıcak servis edin.'
        ]
    ],
    13 => [
        'ad' => 'İskender Kebap',
        'aciklama' => 'Bursa usulü tereyağlı döner kebap, yoğurt yatağında.',
        'kategori' => 'Kebaplar',
        'sure' => '1 saat',
        'premium' => true,
        'resim' => 'görsel/İskender.jpeg',
        'youtube' => 'https://www.youtube.com/embed/cPPVcQU_pqg',
        'malzemeler' => ['500 gr döner eti', '4 adet pide ekmeği', '2 su bardağı yoğurt', '3 yemek kaşığı tereyağı', '2 yemek kaşığı domates sosu', '2 adet domates', 'Sivri biber', 'Tuz'],
        'hazirlanis' => [
            'Döner etini ince ince dilimleyin veya hazır döner kullanın. Tavada kızartın.',
            'Pide ekmeklerini küçük parçalara kesin, tabağa dizin.',
            'Domates sosunu hazırlayın: domatesleri rendeleyin, salça ile kaynatın.',
            'Pide parçalarının üzerine domates sosunu gezdirin.',
            'Kızarmış etleri üzerine dizin. Bol yoğurt ekleyin.',
            'Tereyağını tavada kızdırıp köpürene kadar eritin. Etin üzerine cızırdatarak dökün.'
        ]
    ],
    14 => [
        'ad' => 'Mantı',
        'aciklama' => 'El açması Kayseri mantısı, yoğurtlu ve baharatlı sosla.',
        'kategori' => 'Ana Yemek',
        'sure' => '2 saat',
        'premium' => true,
        'resim' => 'görsel/mantı.jpeg',
        'youtube' => 'https://www.youtube.com/embed/08Q4GFNigkU',
        'malzemeler' => ['3 su bardağı un', '1 adet yumurta', '1 çay kaşığı tuz', 'Su (hamur kıvamına göre)', '250 gr kıyma', '1 adet soğan (rendelenmiş)', 'Yoğurt, sarımsak', 'Tereyağı, pul biber, nane'],
        'hazirlanis' => [
            'Un, yumurta, tuz ve suyu yoğurup sert bir hamur elde edin. 30 dakika dinlendirin.',
            'İç harcı için kıymayı rendelenmiş soğan, tuz ve karabiberle karıştırın.',
            'Hamuru çok ince açın. 2x2 cm kareler kesin.',
            'Her karenin ortasına az miktarda harç koyun. Üçgen şeklinde kapatıp uçlarını birleştirin.',
            'Kaynayan tuzlu suda 10-12 dakika haşlayın.',
            'Sarımsaklı yoğurdu hazırlayın. Tereyağında pul biber ve naneyi kızdırıp üzerine gezdirin.'
        ]
    ],
    15 => [
        'ad' => 'Künefe',
        'aciklama' => 'Hatay usulü peynirli kadayıf tatlısı, sıcak servis edilir.',
        'kategori' => 'Tatlılar',
        'sure' => '30 dk',
        'premium' => true,
        'resim' => 'görsel/Künefe.jpeg',
        'youtube' => 'https://www.youtube.com/embed/gORuqIijPGI',
        'malzemeler' => ['250 gr tel kadayıf', '200 gr tuzsuz peynir (künefe peyniri)', '100 gr tereyağı', 'Şerbet: 2 su bardağı şeker, 1.5 su bardağı su', 'Limon suyu', 'Antep fıstığı (servis için)'],
        'hazirlanis' => [
            'Şerbeti hazırlayın: şeker ve suyu kaynatıp limon suyu ekleyin. Soğumaya bırakın.',
            'Tel kadayıfı ince ince kıyın. Eritilmiş tereyağıyla iyice karıştırın.',
            'Künefe kalıbının altına kadayıfın yarısını bastırarak yayın.',
            'Peyniri orta kısma düzgünce yerleştirin. Kalan kadayıfı üzerine bastırın.',
            'Orta ateşte her iki tarafı da kızarana kadar (5-7 dakika) pişirin.',
            'Sıcak künefeye soğuk şerbeti gezdirin. Antep fıstığı serpip sıcak servis edin.'
        ]
    ],
    16 => [
        'ad' => 'Ali Nazik Kebap',
        'aciklama' => 'Közlenmiş patlıcan yatağında kuzu kebap, nefis bir uyum.',
        'kategori' => 'Kebaplar',
        'sure' => '1 saat',
        'premium' => true,
        'resim' => 'görsel/ali nazik.jpeg',
        'youtube' => 'https://www.youtube.com/embed/gEwYu9UlEjE',
        'malzemeler' => ['500 gr kuzu kuşbaşı', '4 adet patlıcan', '1 su bardağı yoğurt', '2 diş sarımsak', '2 adet domates', '1 adet soğan', 'Tereyağı', 'Tuz, karabiber, pul biber'],
        'hazirlanis' => [
            'Patlıcanları közleyin. Kabuklarını soyup ince kıyın.',
            'Yoğurda ezilmiş sarımsak ve tuz ekleyin. Közlenmiş patlıcanla karıştırın.',
            'Kuzu etini tencerede soğanla kavurun. Su ekleyip yumuşayana kadar pişirin.',
            'Domates ve biberleri ekleyip etin suyunu çektirin.',
            'Servis tabağına patlıcanlı yoğurdu yayın.',
            'Üzerine kavurulmuş etleri dizin. Tereyağında pul biberi kızdırıp üzerine gezdirin.'
        ]
    ],
    17 => [
        'ad' => 'Baklava',
        'aciklama' => '40 kat yufkayla hazırlanan Gaziantep baklavası, fıstıklı.',
        'kategori' => 'Tatlılar',
        'sure' => '2 saat',
        'premium' => true,
        'resim' => 'görsel/baklava.jpeg',
        'youtube' => 'https://www.youtube.com/embed/jALsKSNRkBc',
        'malzemeler' => ['500 gr baklava yufkası (40 kat)', '300 gr iç fıstık veya ceviz', '250 gr tereyağı', 'Şerbet: 3 su bardağı şeker, 2 su bardağı su', '1 yemek kaşığı limon suyu', '1 yemek kaşığı gül suyu (isteğe bağlı)'],
        'hazirlanis' => [
            'Tereyağını eritin. Her yufka katını teker teker tepsiye serip aralarına tereyağı sürün.',
            '20 kat yufkadan sonra kıyılmış fıstığı düzgünce yayın.',
            'Kalan 20 kat yufkayı aynı şekilde tereyağlayarak üzerine serin.',
            'Keskin bıçakla baklava şeklinde (baklava dilimi) kesin.',
            '170 derece fırında 45-50 dakika altın sarısı olana kadar pişirin.',
            'Şerbeti kaynatıp soğutun. Sıcak baklavaya soğuk şerbeti dökün. 2-3 saat dinlendirin.'
        ]
    ],
    18 => [
        'ad' => 'Kuru Fasulye',
        'aciklama' => 'Pastırmalı, özel baharatlı geleneksel kuru fasulye.',
        'kategori' => 'Ana Yemek',
        'sure' => '1.5 saat',
        'premium' => true,
        'resim' => 'görsel/pastırmalı kurufasulye.jpeg',
        'youtube' => 'https://www.youtube.com/embed/Cz5TajaxD-0',
        'malzemeler' => ['2 su bardağı kuru fasulye', '100 gr pastırma', '2 adet soğan', '2 adet domates', '2 yemek kaşığı salça', '1 yemek kaşığı tereyağı', 'Pul biber, karabiber, tuz', '5-6 su bardağı sıcak su'],
        'hazirlanis' => [
            'Fasulyeleri bir gece önceden bol suda bekletin.',
            'Ertesi gün süzüp tencereye alın, üzerini geçecek kadar su ekleyip 15 dakika ön haşlama yapın.',
            'Tencerede tereyağıyla soğanları kavurun. Doğranmış pastırmayı ekleyin.',
            'Salça ve doğranmış domatesleri ekleyip birkaç dakika kavurun.',
            'Fasulyeleri ekleyin, sıcak suyu dökün. Baharatları ekleyin.',
            'Kısık ateşte fasulye yumuşayana kadar (yaklaşık 1-1.5 saat) pişirin. Pilav ile servis edin.'
        ]
    ],
    19 => [
        'ad' => 'Adana Kebap',
        'aciklama' => 'Acılı el kıyması kebap, mangal ateşinde pişirilir.',
        'kategori' => 'Kebaplar',
        'sure' => '45 dk',
        'premium' => true,
        'resim' => 'görsel/adana kebap.jpeg',
        'youtube' => 'https://www.youtube.com/embed/YUum9JIBbMs',
        'malzemeler' => ['500 gr yağlı kuzu kıyma (zırh kıyma)', '1 adet soğan (rendelenmiş)', '5-6 diş sarımsak', 'Pul biber, tuz, karabiber', 'İsot (Urfa biberi)', 'Lavaş ekmeği', 'Közlenmiş domates ve biber', 'Soğan ve maydanoz (servis için)'],
        'hazirlanis' => [
            'Kıymayı geniş bir kaba alın. Rendelenmiş soğan, ezilmiş sarımsak, pul biber, isot, tuz ve karabiberi ekleyin.',
            'En az 10-15 dakika iyice yoğurun. Baharatlar ete iyice geçmelidir.',
            'Geniş şişlere, şişi tamamen saracak şekilde elinizle bastırarak sarın.',
            'Kızgın mangal koru üzerinde her tarafını çevirerek 8-10 dakika pişirin.',
            'Közlenmiş domates ve biberleri hazırlayın.',
            'Lavaş üzerine servis edin. Yanında soğan-maydanoz salatası ile ikram edin.'
        ]
    ],
    20 => [
        'ad' => 'Tavuk Göğsü',
        'aciklama' => 'Osmanlı saray tatlısı, tavuk göğsü ile hazırlanan eşsiz lezzet.',
        'kategori' => 'Tatlılar',
        'sure' => '1 saat',
        'premium' => true,
        'resim' => 'görsel/tavuk göğsü.jpeg',
        'youtube' => 'https://www.youtube.com/embed/I5HpdQAHy7I',
        'malzemeler' => ['500 gr tavuk göğsü (çiğ)', '1 litre süt', '1 su bardağı şeker', '5 yemek kaşığı pirinç unu', '1 yemek kaşığı nişasta', 'Tarçın', '1 yemek kaşığı tereyağı'],
        'hazirlanis' => [
            'Tavuk göğsünü haşlayıp iyice didikleyin. Lifleri çok ince olmalıdır.',
            'Didiklenmiş tavuğu süt içinde 15-20 dakika kaynatıp iyice ezilin.',
            'Pirinç unu ve nişastayı az sütle açıp tencereye ekleyin.',
            'Şekeri ekleyin. Sürekli karıştırarak koyulaşana kadar pişirin (yaklaşık 30 dakika).',
            'Servis kaplarına dökün, üzerini düzeltin.',
            'Soğuduktan sonra buzdolabında 4-5 saat bekletin. Tarçın serperek servis edin.'
        ]
    ],
];
?>
