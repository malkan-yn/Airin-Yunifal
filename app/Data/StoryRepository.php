<?php

namespace App\Data;

/**
 * Central repository for "Twelve Years, One Name."
 * Every chapter is carefully paginated so each physical page fits cleanly
 * without any internal scrolling on desktop or mobile.
 */
class StoryRepository
{
    public static function meta(): array
    {
        return [
            'title' => 'TWELVE YEARS, ONE NAME.',
            'coverTitleLines' => ['TWELVE YEARS', 'ONE NAME'],
            'subtitle' => 'An Interactive Digital Love Letter.',
            'coverSubtitle' => 'A DIGITAL LOVE LETTER',
            'coverPortrait' => '/images/cover-polaroid.jpg',
            'author' => 'Mal',
            'dedicatedTo' => 'Rin (Airin Yunifal)',
            'shortRecipient' => 'Rin',
            'epigraphQuestion' => 'How to be your favorite man, even if you never love me back?',
            'epigraphPromise' => 'Even if you never feel the same way, I think a part of me will always love you, Rin.',
            'finalSurprise' => [
                'line1' => "If fate allows, we'll meet again.",
                'line2' => "I don't know what the future holds. But if our paths ever cross again, I hope you'll meet a better version of me.",
                'closing' => 'Until the next chapter.',
                'signature' => '— Mal',
            ],
        ];
    }

    /**
     * All 12 chapters, paginated cleanly for physical-book pages with zero overflow.
     */
    public static function chapters(): array
    {
        return [
            [
                'number' => '01',
                'slug' => 'the-beginning',
                'title' => 'The Beginning',
                'era' => 'Twelve Years Ago',
                'quote' => '“How to be your favorite man, even if you never love me back?”',
                'pages' => [
                    [
                        'type' => 'chapter-open',
                        'epigraph' => [
                            'How to be your favorite man, even if you never love me back?',
                            'Even if you never feel the same way, I think a part of me will always love you, Rin.',
                        ],
                        'paragraphs' => [
                            [
                                'text' => 'Sudah dua belas tahun lamanya aku menyimpan perasaan ini untukmu. Dua belas tahun bukanlah waktu yang singkat untuk sekadar menyukai seseorang. Entah bagaimana semuanya bermula, yang jelas, sampai hari ini namamu masih menjadi salah satu alasan mengapa aku ingin terus memperbaiki diri.',
                                'style' => 'dropcap',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'number' => '02',
                'slug' => 'little-things-i-remember',
                'title' => 'Little Things I Remember',
                'era' => 'Early Memories',
                'quote' => '“Sesederhana itu caraku merasa bahagia.”',
                'pages' => [
                    [
                        'type' => 'chapter-open',
                        'paragraphs' => [
                            [
                                'text' => 'Rin, kamu tahu tidak? Dahulu aku sering sekali mencari perhatianmu. Bahkan, aku pernah menabrak gerbang musala hanya karena terlalu sibuk berusaha membuatmu memperhatikanku. Kalau diingat-ingat sekarang, rasanya cukup memalukan, bukan? Aku selalu ingin terlihat keren setiap kali berada di dekatmu. Seolah-olah ada sesuatu yang harus kubuktikan, meskipun sebenarnya aku hanya ingin mendapatkan sedikit perhatian darimu.',
                                'style' => 'dropcap',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Aku masih ingat ketika lomba jalan sehat berlangsung. Di antara banyaknya teman yang berkumpul, mataku selalu berusaha menemukan keberadaanmu. Begitu pula saat penampilan tari Saman pada malam perayaan 17 Agustus. Aku sengaja memilih posisi di sebelahmu, hanya agar bisa berada lebih dekat dan menikmati kesempatan untuk berada di sampingmu. Sesederhana itu caraku merasa bahagia.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'number' => '03',
                'slug' => 'the-memories-of-school',
                'title' => 'The Memories of School',
                'era' => 'Growing Up',
                'quote' => '“Sejak mengenal perasaan ini, aku menemukan alasan untuk terus bertumbuh.”',
                'pages' => [
                    [
                        'type' => 'chapter-open',
                        'paragraphs' => [
                            [
                                'text' => 'Ah, dan ada satu kenangan lain yang mungkin masih kamu ingat. Dulu, kita pernah dijodoh-jodohkan. Katanya, aku adalah suamimu, kamu istriku, dan keponakan Om Agus menjadi anak kita. Mendengar candaan itu saja sudah cukup membuatku salah tingkah. Aku bahkan diam-diam berharap, semoga suatu hari nanti candaan sederhana itu bisa menjadi kenyataan. Semoga kelak, jika takdir mengizinkan, kamulah orang yang akan berjalan bersamaku.',
                                'style' => 'dropcap',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Aku tahu, hidup tidak selalu berjalan sesuai dengan apa yang kita inginkan. Akan selalu ada rintangan, jarak, dan hal-hal yang mungkin tidak bisa kita kendalikan. Namun, aku ingin terus berusaha menjadi seseorang yang lebih baik. Bukan semata-mata agar bisa mendapatkanmu, tetapi juga karena sejak mengenal perasaan ini, aku menemukan alasan untuk terus bertumbuh.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'number' => '04',
                'slug' => 'the-things-i-never-said',
                'title' => 'The Things I Never Said',
                'era' => 'Quiet Affection',
                'quote' => '“Sifat sederhana itu justru menjadi salah satu hal yang kusukai darimu.”',
                'pages' => [
                    [
                        'type' => 'chapter-open',
                        'paragraphs' => [
                            [
                                'text' => 'Pernahkah kamu bertanya-tanya mengapa seseorang bisa begitu mudah mengingat orang yang disukainya? Sebab aku sendiri sering mengalaminya. Setiap kali melihat perempuan cantik, entah mengapa pikiranku justru kembali kepadamu. Bahkan, aku pernah memimpikanmu, meskipun sekarang aku sudah tidak ingat apa yang terjadi di dalam mimpi itu. Lucu memang, bagaimana seseorang bisa hadir begitu jauh dalam pikiran, bahkan ketika sedang terlelap.',
                                'style' => 'dropcap',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Aku juga pernah mendengar kabar bahwa kamu berencana melanjutkan pendidikan ke Yogyakarta, mengikuti ayahmu ke luar kota. Jujur, ada sedikit kesedihan ketika mendengarnya. Aku takut jarak akan membuat kita semakin jauh dan kesempatan untuk bertemu menjadi semakin sedikit. Ada pula ketakutan lain yang terkadang sulit kujelaskan: bagaimana jika suatu hari nanti kamu menemukan seseorang yang lebih baik dariku? Bagaimana jika perasaan yang selama ini kusimpan ternyata hanya menjadi cerita sepihak?',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Mungkin karena itulah, semakin besar perasaanku kepadamu, semakin besar pula ketakutanku akan kehilangan kesempatan untuk mengenalmu lebih jauh. Namun, aku sadar bahwa kamu bukanlah seseorang yang bisa kumiliki hanya karena aku sudah menunggu begitu lama. Kamu punya kehidupan, pilihan, dan masa depanmu sendiri. Aku hanya berharap, di antara semua kemungkinan yang ada, semoga suatu hari nanti kita masih diberi kesempatan untuk saling mengenal lebih dekat.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Aku bahkan pernah mencari tahu sedikit tentang dirimu melalui teman yang pernah satu kelas denganmu. Namanya Raihan, teman yang katanya kamu sebut sebagai seorang wibu itu. Dari cerita yang kudengar, kamu adalah seseorang yang pendiam. Dan anehnya, sifat sederhana itu justru menjadi salah satu hal yang kusukai darimu. Mungkin ada banyak hal tentang dirimu yang belum kuketahui, tetapi justru itulah yang membuatku ingin mengenalmu lebih jauh.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'number' => '05',
                'slug' => 'a-chapter-i-regret',
                'title' => 'A Chapter I Regret',
                'era' => 'Grade Ten & Lessons',
                'quote' => '“Tidak menjadikan seseorang sebagai pelarian dari perasaan yang belum selesai.”',
                'pages' => [
                    [
                        'type' => 'chapter-open',
                        'paragraphs' => [
                            [
                                'text' => 'Namun, tidak semua bagian dari perjalanan ini menyimpan kenangan yang indah. Ada beberapa keputusan masa lalu yang sampai sekarang masih sering kupikirkan.',
                                'style' => 'dropcap',
                            ],
                            [
                                'text' => 'Ketika kelas sepuluh, tepatnya saat awal masa MPLS, ada seseorang dari kelasku yang mulai menunjukkan ketertarikannya kepadaku. Namanya Dewi Mulyani. Saat itu aku masih belum terlalu memahami bagaimana seharusnya menanggapi seseorang yang memiliki perasaan terhadapku. Tidak lama kemudian, aku juga mulai dekat dengan Khairani. Mungkin kamu mengenalnya.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Aku mengakui bahwa saat itu aku melakukan banyak kesalahan. Aku mendekati seseorang bukan karena benar-benar memahami perasaanku sendiri, melainkan karena ingin menghindari kedekatan dengan orang lain. Aku terlalu egois dan tidak memikirkan bagaimana keputusan itu bisa memengaruhi perasaan orang-orang di sekitarku.',
                                'style' => 'normal',
                            ],
                            [
                                'text' => 'Ada satu hal yang mungkin tidak pernah kamu sadari, Rin. Setiap kali aku mengunggah foto atau sesuatu yang berkaitan dengan Khairani di akun Instagram-ku, aku selalu menyembunyikannya darimu. Entah karena takut kamu mengetahui masa laluku atau karena aku masih ingin terlihat seperti seseorang yang tidak pernah memiliki kedekatan dengan perempuan lain di hadapanmu.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Sekarang jika dipikirkan kembali, tindakan itu terasa begitu kekanak-kanakan. Aku terlalu sibuk memikirkan bagaimana kamu akan memandangku sampai lupa bahwa aku juga harus bertanggung jawab atas keputusan yang kuambil sendiri.',
                                'style' => 'normal',
                            ],
                            [
                                'text' => 'Pada akhirnya, kedekatanku dengan Khairani pun berakhir. Setelah kurang lebih tiga bulan, hubungan itu mulai kehilangan arah. Ada banyak hal yang membuatku merasa tidak cocok, hingga akhirnya kami semakin menjauh. Pada masa itu, aku merasa kehilangan banyak hal sekaligus. Dan ketika mengetahui bahwa kamu mungkin sudah memiliki pandangan yang berbeda tentang diriku, ada rasa malu yang sulit dijelaskan.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Sejak saat itu, aku mulai lebih banyak merenungkan diriku sendiri. Aku tidak ingin terus mengulang kesalahan yang sama. Aku ingin menjadi seseorang yang lebih dewasa, yang mampu memahami perasaan orang lain dan tidak menjadikan seseorang sebagai pelarian dari perasaan yang belum selesai.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'number' => '06',
                'slug' => 'the-years-of-waiting',
                'title' => 'The Years of Waiting',
                'era' => 'Time Passes',
                'quote' => '“Waktu terus berjalan. Perasaanku kepadamu ternyata tidak ikut menghilang.”',
                'pages' => [
                    [
                        'type' => 'chapter-open',
                        'paragraphs' => [
                            [
                                'text' => 'Lalu, waktu terus berjalan. Perasaanku kepadamu ternyata tidak ikut menghilang.',
                                'style' => 'dropcap',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'number' => '07',
                'slug' => 'your-seventeenth-birthday',
                'title' => 'Your Seventeenth Birthday',
                'era' => 'Seventeen',
                'quote' => '“Best Wishes — doa yang tidak berani kuucapkan secara langsung.”',
                'pages' => [
                    [
                        'type' => 'chapter-open',
                        'paragraphs' => [
                            [
                                'text' => 'Aku masih menyimpan banyak hal kecil tentangmu. Bahkan, aku mencari tahu tanggal ulang tahunmu. Ketika kamu menginjak usia tujuh belas tahun, aku memasang sebuah lagu di Instagram Notes. Ada potongan lirik yang berbunyi tentang wajahmu yang bergemilang pelan, diiringi doa-doa. Aku menambahkan caption sederhana: Best Wishes.',
                                'style' => 'dropcap',
                            ],
                            [
                                'text' => 'Aku tidak tahu apakah saat itu kamu menyadarinya atau tidak. Namun, bagiku, itu adalah salah satu cara sederhana untuk menyampaikan doa yang tidak berani kuucapkan secara langsung.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'number' => '08',
                'slug' => 'your-eighteenth-birthday',
                'title' => '00:00 — Your Eighteenth Birthday',
                'era' => '14th at Midnight',
                'quote' => '“Bagiku, bisa menyampaikan ucapan itu saja sudah cukup.”',
                'pages' => [
                    [
                        'type' => 'chapter-open',
                        'paragraphs' => [
                            [
                                'text' => 'Kemudian, ulang tahunmu yang kedelapan belas semakin dekat. Aku menunggunya dari hari ke hari, dari bulan ke bulan. Sampai akhirnya, tepat pada tanggal 14, aku memberanikan diri melakukan sesuatu yang sebelumnya tidak pernah terpikirkan: membuat akun Instagram kedua hanya untuk mengucapkan selamat ulang tahun kepadamu.',
                                'style' => 'dropcap',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Tepat pukul 00.00, aku mulai mengetik pesan itu. Aku menyusunnya kata demi kata, memperbaiki setiap kalimat, memastikan tidak ada kesalahan grammar, dan berusaha membuatnya terdengar sebaik mungkin. Setelah selesai, aku mengirimkannya dengan tulus. Aku bahkan tidak terlalu mengharapkan balasan darimu. Bagiku, bisa menyampaikan ucapan itu saja sudah cukup.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'number' => '09',
                'slug' => 'a-notification-ill-never-forget',
                'title' => "A Notification I'll Never Forget",
                'era' => 'The Morning After',
                'quote' => '“reenvlf menyukai postingan Anda.”',
                'pages' => [
                    [
                        'type' => 'chapter-open',
                        'paragraphs' => [
                            [
                                'text' => 'Namun, keesokan paginya, ada sesuatu yang membuat hariku terasa jauh lebih menyenangkan.',
                                'style' => 'dropcap',
                            ],
                            [
                                'text' => 'Ketika membuka ponsel, aku melihat sebuah notifikasi Instagram:',
                                'style' => 'normal',
                            ],
                            [
                                'text' => 'reenvlf menyukai postingan Anda.',
                                'style' => 'callout-italic',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Sederhana sekali, bukan? Hanya sebuah notifikasi kecil. Namun, entah mengapa, aku begitu bahagia sampai melompat-lompat di atas kasur. Mungkin bagi orang lain itu bukanlah sesuatu yang istimewa, tetapi bagiku, perhatian kecil darimu terasa begitu berarti.',
                                'style' => 'normal',
                            ],
                            [
                                'text' => 'Setelah itu, aku mulai menyadari bahwa kamu beberapa kali menyukai Instagram Story yang kuunggah. Dari sana, muncul sedikit harapan dalam pikiranku. Apakah masih pantas bagiku untuk terus menyimpan perasaan ini? Apakah mungkin suatu hari nanti kita bisa berbincang lebih banyak?',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'number' => '10',
                'slug' => 'the-first-conversation',
                'title' => 'The First Conversation',
                'era' => 'First Direct Message',
                'quote' => '“Goodluck for ur TKA, Mal. Hope everything goes well.”',
                'pages' => [
                    [
                        'type' => 'chapter-open',
                        'paragraphs' => [
                            [
                                'text' => 'Dan ternyata, ada sesuatu yang jauh lebih membahagiakan daripada sekadar sebuah tanda suka.',
                                'style' => 'dropcap',
                            ],
                            [
                                'text' => 'Untuk pertama kalinya setelah sekian lama, kamu mengirimkan pesan kepadaku.',
                                'style' => 'normal',
                            ],
                            [
                                'text' => '“Goodluck for ur TKA, Mal. Hope everything goes well.”',
                                'style' => 'callout-italic',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Aku masih ingat betapa terkejut sekaligus senangnya diriku ketika membaca pesan itu. Rasanya sulit dipercaya bahwa seseorang yang selama ini hanya bisa kuperhatikan dari kejauhan akhirnya mengirimkan pesan secara langsung kepadaku.',
                                'style' => 'normal',
                            ],
                            [
                                'text' => 'Aku pun membalasnya dengan sangat hati-hati. Ada keinginan besar dalam diriku agar percakapan itu tidak berhenti sampai di situ. Aku ingin mengenalmu lebih jauh, mendengar ceritamu, dan mengetahui lebih banyak hal tentang kehidupanmu.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Dan perlahan, hal yang kuharapkan itu mulai terjadi.',
                                'style' => 'normal',
                            ],
                            [
                                'text' => 'Kita mulai saling bertukar pesan. Memang tidak setiap saat dan tidak selalu intens, tetapi bagiku setiap percakapan memiliki arti tersendiri. Bahkan, terkadang aku sengaja membalas pesanmu setelah beberapa jam. Bukan karena tidak ingin berbicara denganmu, melainkan karena aku takut mengganggu waktu dan kesibukanmu. Aku ingin menghargai waktumu sebagaimana aku menghargai setiap kesempatan untuk berbincang denganmu.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Percakapan kita pun semakin panjang. Awalnya hanya tentang persiapan TKA, kemudian berkembang menjadi pembicaraan mengenai pendidikan, masa depan, dan berbagai hal lainnya. Ada satu hal yang selalu kusukai dari caramu membalas pesan: kamu hampir selalu menyisipkan pertanyaan di setiap jawabanmu. Hal sederhana itu membuat percakapan kita terus berlanjut. Aku pun berusaha melakukan hal yang sama agar tidak ada alasan bagi obrolan kita untuk berhenti begitu saja.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'number' => '11',
                'slug' => 'where-we-are-now',
                'title' => 'Where We Are Now',
                'era' => 'Today',
                'quote' => '“Melihat wajahmu sekali lagi sebelum kamu benar-benar pergi melanjutkan pendidikan ke luar kota.”',
                'pages' => [
                    [
                        'type' => 'chapter-open',
                        'paragraphs' => [
                            [
                                'text' => 'Mungkin kamu tidak menyadarinya, tetapi setiap kali sebuah pesan darimu muncul di layar ponselku, ada semangat baru yang muncul dalam diriku. Aku menjadi lebih termotivasi untuk belajar, memperbaiki diri, dan mempersiapkan masa depan. Seolah-olah kehadiranmu, meskipun hanya melalui sebuah pesan singkat, mampu mengingatkanku bahwa masih banyak hal yang harus kuperjuangkan.',
                                'style' => 'dropcap',
                            ],
                            [
                                'text' => 'Dan sekarang, percakapan itu masih berlangsung. Aku tidak tahu akan sampai kapan, tetapi aku berharap cerita kecil ini tidak berakhir terlalu cepat.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Rin, ada satu hal yang ingin sekali kulakukan: melihat wajahmu sekali lagi sebelum kamu benar-benar pergi melanjutkan pendidikan ke luar kota. Aku tidak tahu kapan kesempatan itu akan datang, tetapi aku sungguh berharap kita masih bisa bertemu. Aku tidak ingin pertemuan berikutnya menjadi pertemuan terakhir yang hanya bisa kukenang dari kejauhan.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'number' => '12',
                'slug' => 'a-letter-to-the-future',
                'title' => 'A Letter to the Future',
                'era' => 'Ahead of Us',
                'quote' => '“Tunggu aku di masa depan, Rin.”',
                'pages' => [
                    [
                        'type' => 'chapter-open',
                        'paragraphs' => [
                            [
                                'text' => 'Aku tidak tahu bagaimana akhir dari cerita ini. Aku juga tidak tahu apakah suatu hari nanti kamu akan membaca tulisan ini dan memahami semua hal yang selama ini kusimpan. Mungkin kita akan dipertemukan kembali dalam keadaan yang jauh lebih baik. Mungkin pula kehidupan akan membawa kita ke jalan yang berbeda.',
                                'style' => 'dropcap',
                            ],
                            [
                                'text' => 'Namun, satu hal yang pasti: aku bersyukur pernah mengenalmu dan memiliki kesempatan untuk menyimpan begitu banyak kenangan tentangmu.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Jika suatu hari nanti kita benar-benar dipertemukan kembali, aku berharap kamu akan melihat seseorang yang sudah jauh lebih baik daripada dirinya yang dulu. Seseorang yang tidak lagi berusaha terlihat keren hanya untuk mendapatkan perhatianmu, tetapi seseorang yang benar-benar memiliki sesuatu untuk dibanggakan.',
                                'style' => 'normal',
                            ],
                            [
                                'text' => 'Untuk sekarang, aku hanya ingin menjalani semuanya dengan baik. Aku tidak ingin memaksakan perasaanmu, tidak ingin mengganggu perjalanan hidupmu, dan tidak ingin menjadikan penantianku sebagai beban bagimu.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-cont',
                        'paragraphs' => [
                            [
                                'text' => 'Teruslah mengejar apa yang kamu impikan, Rin. Semoga semua hal baik selalu menyertaimu, di mana pun nanti kamu berada.',
                                'style' => 'normal',
                            ],
                            [
                                'text' => 'Dan jika takdir masih memberikan kesempatan, semoga suatu hari nanti kita bisa bertemu kembali, bukan sebagai dua orang yang hanya saling mengenal dari kejauhan, melainkan sebagai dua orang yang akhirnya memiliki kesempatan untuk mengenal satu sama lain dengan lebih dalam.',
                                'style' => 'normal',
                            ],
                        ],
                    ],
                    [
                        'type' => 'chapter-finale',
                        'paragraphs' => [
                            [
                                'text' => 'Tunggu aku di masa depan, Rin. Bukan karena kamu harus menungguku, tetapi karena aku masih ingin menjadi seseorang yang pantas untuk berdiri di sampingmu.',
                                'style' => 'bold-promise',
                            ],
                            [
                                'text' => 'With all the words I never had the courage to say.',
                                'style' => 'closing-italic',
                            ],
                            [
                                'text' => '— Mal',
                                'style' => 'signature',
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Builds the flat ordered list of physical book pages for StPageFlip.
     */
    public static function bookPages(): array
    {
        $pages = [];

        $pages[] = [
            'pageIndex' => 0,
            'kind' => 'dedication',
            'chapterNumber' => '00',
            'chapterSlug' => 'dedication',
            'chapterTitle' => 'Dedication',
            'era' => 'Private Edition',
            'isChapterStart' => true,
            'data' => self::meta(),
        ];

        $pageIndex = 1;
        foreach (self::chapters() as $chapter) {
            foreach ($chapter['pages'] as $subIdx => $pageContent) {
                $pages[] = [
                    'pageIndex' => $pageIndex,
                    'kind' => $pageContent['type'],
                    'chapterNumber' => $chapter['number'],
                    'chapterSlug' => $chapter['slug'],
                    'chapterTitle' => $chapter['title'],
                    'era' => $chapter['era'],
                    'quote' => $chapter['quote'],
                    'isChapterStart' => $subIdx === 0,
                    'data' => $pageContent,
                ];
                $pageIndex++;
            }
        }

        $pages[] = [
            'pageIndex' => $pageIndex,
            'kind' => 'secret-end',
            'chapterNumber' => 'XII',
            'chapterSlug' => 'secret-page',
            'chapterTitle' => 'The Secret Page',
            'era' => 'After the Last Word',
            'isChapterStart' => false,
            'data' => [
                'note' => 'Kamu sudah sampai di halaman paling akhir dari buku ini. Ada satu surat terakhir yang menunggu untuk dibuka.',
            ],
        ];

        return $pages;
    }

    public static function timeline(): array
    {
        return [
            [
                'id' => 'ms-01',
                'number' => '01',
                'year' => 'Twelve Years Ago',
                'title' => 'Where One Name First Stayed',
                'description' => 'Awal mula perasaan yang bertahan selama dua belas tahun—menjadi alasan diam-diam untuk terus memperbaiki diri.',
                'chapterNumber' => '01',
                'chapterTitle' => 'The Beginning',
            ],
            [
                'id' => 'ms-02',
                'number' => '02',
                'year' => 'School Days',
                'title' => 'Seeking Your Notice',
                'description' => 'Dari insiden gerbang musala, lomba jalan sehat, posisi sebelahmu saat tari Saman 17 Agustus, hingga candaan masa kecil yang selalu membekas.',
                'chapterNumber' => '02',
                'chapterTitle' => 'Little Things I Remember',
            ],
            [
                'id' => 'ms-03',
                'number' => '03',
                'year' => 'Quiet Years',
                'title' => 'Thoughts of Yogyakarta & Distance',
                'description' => 'Ketakutan mendengar rencana pendidikanmu ke Yogyakarta dan pertanyaan-pertanyaan yang tidak pernah terucap langsung.',
                'chapterNumber' => '04',
                'chapterTitle' => 'The Things I Never Said',
            ],
            [
                'id' => 'ms-04',
                'number' => '04',
                'year' => 'Grade Ten (MPLS)',
                'title' => 'Mistakes & Reflection',
                'description' => 'Keputusan yang keliru di masa kelas sepuluh, rasa malu, dan titik balik untuk menjadi lebih dewasa dan bertanggung jawab.',
                'chapterNumber' => '05',
                'chapterTitle' => 'A Chapter I Regret',
            ],
            [
                'id' => 'ms-05',
                'number' => '05',
                'year' => '17th Birthday',
                'title' => 'Instagram Notes — Best Wishes',
                'description' => 'Sebuah lagu dengan potongan lirik doa dan caption sederhana "Best Wishes" untuk merayakanmu dari kejauhan.',
                'chapterNumber' => '07',
                'chapterTitle' => 'Your Seventeenth Birthday',
            ],
            [
                'id' => 'ms-06',
                'number' => '06',
                'year' => '14th · 00:00',
                'title' => 'Midnight on Your Eighteenth',
                'description' => 'Menunggu pukul 00:00 tepat di tanggal 14, menyusun setiap kata ucapan ulang tahun dengan tulus.',
                'chapterNumber' => '08',
                'chapterTitle' => '00:00 — Your Eighteenth Birthday',
            ],
            [
                'id' => 'ms-07',
                'number' => '07',
                'year' => 'The Next Morning',
                'title' => 'reenvlf menyukai postingan Anda.',
                'description' => 'Satu notifikasi Instagram sederhana yang terasa begitu berarti hingga membuat pagi hari itu tak terlupakan.',
                'chapterNumber' => '09',
                'chapterTitle' => "A Notification I'll Never Forget",
            ],
            [
                'id' => 'ms-08',
                'number' => '08',
                'year' => 'TKA & Beyond',
                'title' => '“Goodluck for ur TKA, Mal.”',
                'description' => 'Pesan pertamamu yang membuka percakapan panjang tentang TKA, pendidikan, masa depan, dan pertanyaan-pertanyaan kecil yang menjaganya tetap hidup.',
                'chapterNumber' => '10',
                'chapterTitle' => 'The First Conversation',
            ],
            [
                'id' => 'ms-09',
                'number' => '09',
                'year' => 'The Present & Future',
                'title' => 'Becoming Worthy of Standing Beside You',
                'description' => 'Harapan untuk melihatmu sekali lagi sebelum pergi, dan janji tenang untuk terus menjadi pribadi yang pantas di masa depan.',
                'chapterNumber' => '12',
                'chapterTitle' => 'A Letter to the Future',
            ],
        ];
    }

    public static function envelopes(): array
    {
        return [
            [
                'id' => 'env-1',
                'roman' => 'I',
                'title' => 'Things I Never Told You',
                'subtitle' => 'Tentang keberanian yang selalu kutahan',
                'salutation' => 'Untuk Rin,',
                'paragraphs' => [
                    'Selama dua belas tahun, ada banyak hal yang hanya sanggup kutulis di dalam pikiran sendiri. Aku sering terlihat biasa saja di hadapanmu, padahal di balik itu selalu ada keinginan sederhana untuk membuatmu melihatku sedikit lebih lama.',
                    'Mungkin aku belum cukup berani mengatakannya secara langsung, tetapi setiap perhatian kecil darimu—sekecil apa pun itu—selalu tinggal jauh lebih lama dari yang pernah kamu kira.',
                ],
                'signOff' => '— Mal',
            ],
            [
                'id' => 'env-2',
                'roman' => 'II',
                'title' => 'The Words I Kept',
                'subtitle' => 'Bagian dari diri yang kutemukan setelah belajar dari penyesalan',
                'salutation' => 'Rin,',
                'paragraphs' => [
                    'Aku tidak pernah bangga dengan kesalahan dan ego yang pernah kubuat di masa lalu. Justru dari rasa malu dan penyesalan itulah aku belajar untuk berhenti lari dan mulai bertanggung jawab atas perasaanku sendiri.',
                    'Kata-kata yang kusimpan selama ini bukan untuk menuntut balasan apa pun darimu. Aku menyimpannya sebagai pengingat agar aku tumbuh menjadi seseorang yang lebih matang dan lebih jujur.',
                ],
                'signOff' => '— Mal',
            ],
            [
                'id' => 'env-3',
                'roman' => 'III',
                'title' => 'If You Only Knew',
                'subtitle' => 'Arti dari tengah malam dan pesan-pesan singkat',
                'salutation' => 'Untukmu yang mungkin tidak sadar,',
                'paragraphs' => [
                    'Seandainya kamu tahu betapa berartinya melihat namamu muncul di layar ponselku pagi itu, atau betapa aku menunggu setiap pertanyaan kecil di akhir balasanmu agar percakapan kita tidak langsung berhenti.',
                    'Di balik jeda beberapa jam saat membalas pesanmu, tidak pernah ada rasa acuh—hanya rasa hormat karena aku tidak ingin mengganggu waktumu.',
                ],
                'signOff' => '— Mal',
            ],
            [
                'id' => 'env-4',
                'roman' => 'IV',
                'title' => 'A Wish for Your Future',
                'subtitle' => 'Doa paling tenang untuk langkahmu',
                'salutation' => 'Untuk Airin Yunifal,',
                'paragraphs' => [
                    'Ke mana pun tujuan pendidikan dan langkah hidupmu membawamu nanti, teruslah melangkah dengan tenang. Jangan pernah merasa terbebani oleh cerita yang kusimpan ini.',
                    'Aku hanya berharap semesta selalu menjagamu—dan jika suatu hari nanti takdir memberi ruang untuk kita bertemu kembali, kamu akan bertemu versi diriku yang benar-benar bisa kubanggakan.',
                ],
                'signOff' => '— Mal',
            ],
        ];
    }
}
