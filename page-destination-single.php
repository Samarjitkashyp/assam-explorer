<?php
/**
 * Template Name: Single Destination
 *
 * Dynamic Single Destination guide page template for Assam Explorer.
 * Supports ?dest= query parameter for curated Assam destinations.
 *
 * @package Assam_Explorer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$ae_img_uri = get_template_directory_uri() . '/assets/images/';

$ae_destinations = array(
	'kamrup-metropolitan' => array(
		'name'         => 'Kamrup Metropolitan (Guwahati)',
		'short_name'   => 'Guwahati',
		'category'     => 'Heritage & Temples',
		'hero_image'   => 'kamrup.jpg',
		'subtitle'     => 'The vibrant gateway to Northeast India, where ancient Shakti shrines, Brahmaputra river cruises, and hillside views meet modern Assamese hospitality.',
		'best_time'    => 'Oct – Apr',
		'duration'     => '2–3 Days',
		'budget'       => 'From ₹8,500',
		'nearest_hub'  => 'Lokpriya Gopinath Bordoloi Intl. Airport (GAU)',
		'overview'     => array(
			'Guwahati, the heart of Kamrup Metropolitan district, sits gracefully along the southern bank of the mighty Brahmaputra River. Revered as the ancient city of Pragjyotishpura, it blends centuries-old spiritual traditions with bustling riverfront promenades and lush green hills.',
			'Whether you are beginning an epic Northeast India circuit or planning a focused cultural getaway, Guwahati offers effortless access to sacred hilltops, river-island temples, heritage museums, and authentic Assamese cuisine.',
		),
		'highlights'   => array(
			array(
				'title' => 'Sacred Shakti Peetha',
				'desc'  => 'Seek blessings at the iconic Kamakhya Temple atop Nilachal Hill, overlooking the Brahmaputra.',
			),
			array(
				'title' => 'Brahmaputra River Cruises',
				'desc'  => 'Enjoy golden-hour ferry rides and dinner cruises past Umananda Island and Saraighat Bridge.',
			),
			array(
				'title' => 'Assamese Heritage & Museums',
				'desc'  => 'Explore Srimanta Sankardev Kalakshetra and Assam State Museum for tribal art and Ahom history.',
			),
			array(
				'title' => 'Seamless Transit Hub',
				'desc'  => 'Direct flights, major rail connections, and highway links to Kaziranga, Shillong, and Tawang.',
			),
		),
		'attractions'  => array(
			array(
				'name'  => 'Kamakhya Temple',
				'tag'   => 'Spiritual Landmark',
				'image' => 'kamrup.jpg',
				'desc'  => 'One of India’s foremost Shakti Peethas perched on Nilachal Hill with panoramic river views.',
			),
			array(
				'name'  => 'Umananda River Island',
				'tag'   => 'River & Wildlife',
				'image' => 'brahmaputra.jpg',
				'desc'  => 'The world’s smallest inhabited river island, home to an ancient Shiva temple and golden langurs.',
			),
			array(
				'name'  => 'Srimanta Sankardev Kalakshetra',
				'tag'   => 'Culture & Art',
				'image' => 'kalakshetra.jpg',
				'desc'  => 'A sprawling cultural complex showcasing Assamese Vaishnavite heritage, folk art, and open-air stages.',
			),
		),
		'reach'        => array(
			'air'   => 'Lokpriya Gopinath Bordoloi International Airport (GAU) is 22 km from the city center with direct flights from Delhi, Kolkata, Mumbai, and Bengaluru.',
			'train' => 'Guwahati Junction (GHY) and Kamakhya Junction (KYQ) connect seamlessly with major Indian cities via Rajdhani and express trains.',
			'road'  => 'Well-connected via NH-27 and NH-17 with regular ASTC buses, shared sumos, and private tourist cabs across Assam and Meghalaya.',
		),
		'tips'         => array(
			'Visit Kamakhya Temple early in the morning (before 7:00 AM) or pre-book VIP darshan passes to avoid long queues.',
			'Carry light cottons in summer and a light jacket between November and February for breezy riverfront evenings.',
			'Book sunset Brahmaputra cruises from Fancy Bazaar or Uzan Bazaar ghats at least a day in advance on weekends.',
			'Try authentic Assamese thali, masor tenga, and Khar at trusted local kitchens in Uzan Bazaar or Beltola.',
		),
		'itinerary'    => array(
			array(
				'day'   => 'Day 01',
				'title' => 'Nilachal Hill & Brahmaputra Sunset Cruise',
				'desc'  => 'Begin with an early morning darshan at Kamakhya Temple atop Nilachal Hill, followed by a visit to Nabagraha Temple and the Assam State Museum. As dusk settles, board a golden-hour Brahmaputra river cruise past Saraighat Bridge.',
			),
			array(
				'day'   => 'Day 02',
				'title' => 'Umananda River Island & Kalakshetra',
				'desc'  => 'Take a morning ferry from Uzan Bazaar ghat to Umananda Island to spot golden langurs and visit the ancient Shiva shrine. Spend the afternoon exploring Srimanta Sankardev Kalakshetra’s folk galleries and Pan Bazaar’s craft shops.',
			),
			array(
				'day'   => 'Day 03',
				'title' => 'Basistha Ashram, Deepor Beel & Local Markets',
				'desc'  => 'Enjoy birdwatching along the wetlands of Deepor Beel, visit the tranquil forest streams of Basistha Ashram, and unwind with an authentic Assamese thali lunch before evening shopping at Fancy Bazaar.',
			),
		),
		'seasons'      => array(
			array(
				'period' => 'Oct – Feb (Peak Season)',
				'temp'   => '11°C – 24°C • Crisp & Sunny',
				'desc'   => 'Ideal weather for temple walks, open-deck Brahmaputra cruises, and comfortable city sightseeing with cool evenings.',
			),
			array(
				'period' => 'Mar – May (Spring & Festivals)',
				'temp'   => '20°C – 33°C • Warm & Festive',
				'desc'   => 'Vibrant Rongali Bihu celebrations in April bring cultural performances across Guwahati; mornings remain pleasant for temple visits.',
			),
			array(
				'period' => 'Jun – Sep (Lush Monsoon)',
				'temp'   => '25°C – 32°C • Tropical Showers',
				'desc'   => 'The Brahmaputra swells dramatically and surrounding hills turn emerald green; Ambubachi Mela draws pilgrims in June.',
			),
		),
		'stays'        => array(
			'Uzan Bazaar & Riverfront Heritage Stays — Quiet colonial-style boutique hotels steps away from Brahmaputra ghats.',
			'GS Road & Christian Basti Luxury Hotels — Modern business and family resorts with easy airport and highway access.',
			'Beltola & Panjabari Eco-Boutiques — Serene residential stays close to Kalakshetra and NH-27.',
		),
		'cuisine'      => array(
			'Assamese Veg & Fish Thali — Steamed Joha rice served with Khar, Masor Tenga (sour fish curry), and Pitika.',
			'Duck Curry with Ash Gourd (Haanh Kumura) — A rich slow-cooked winter delicacy found in traditional Uzan Bazaar kitchens.',
			'Pitha & Jolpan — Handcrafted rice cakes, Til Pitha, and creamy curd with jaggery.',
		),
	),
	'kamrup-rural'        => array(
		'name'         => 'Kamrup (Rural) – Chandubi & Hajo',
		'short_name'   => 'Kamrup Rural',
		'category'     => 'Wildlife & Nature',
		'hero_image'   => 'about.jpg',
		'subtitle'     => 'Escape to tranquil forest-fringed Chandubi Lake, Sualkuchi’s handloom silk looms, and the harmonious multi-faith shrines of Hajo.',
		'best_time'    => 'Nov – Mar',
		'duration'     => '1–2 Days',
		'budget'       => 'From ₹8,500',
		'nearest_hub'  => 'Guwahati Airport (55 km)',
		'overview'     => array(
			'Just an hour’s drive southwest and northwest of Guwahati, Kamrup Rural unveils Assam’s quieter countryside of emerald lagoons, traditional weaving villages, and centuries-old pilgrimage hills.',
			'From boating across the earthquake-born Chandubi Lake to watching master artisans weave golden Muga silk in Sualkuchi, this region is ideal for slow, immersive day trips and eco-camp stays.',
		),
		'highlights'   => array(
			array(
				'title' => 'Chandubi Lake & Eco-Camps',
				'desc'  => 'Paddle wooden country boats across calm waters framed by Garo foothills and bamboo groves.',
			),
			array(
				'title' => 'Sualkuchi Silk Weaving',
				'desc'  => 'Witness Assam’s "Manchester of the East" where families weave Pat, Eri, and golden Muga silk.',
			),
			array(
				'title' => 'Hajo Multi-Faith Heritage',
				'desc'  => 'Visit Hayagriva Madhava Temple and Powa Mecca, revered by Hindus, Buddhists, and Muslims alike.',
			),
			array(
				'title' => 'Birdwatching & Trails',
				'desc'  => 'Spot migratory waterfowl and explore peaceful village trails away from city crowds.',
			),
		),
		'attractions'  => array(
			array(
				'name'  => 'Chandubi Lake',
				'tag'   => 'Natural Lagoon',
				'image' => 'about.jpg',
				'desc'  => 'A serene tectonic lake formed in 1897, famous for country-boat rides, lakeside picnics, and tribal cuisine.',
			),
			array(
				'name'  => 'Sualkuchi Weaving Village',
				'tag'   => 'Living Craft',
				'image' => 'kalakshetra.jpg',
				'desc'  => 'Walk through rhythmic handloom workshops and shop directly for authentic GI-tagged Muga and Pat silk.',
			),
			array(
				'name'  => 'Hayagriva Madhava Temple, Hajo',
				'tag'   => 'Sacred Heritage',
				'image' => 'kamrup.jpg',
				'desc'  => 'An ancient stone hilltop temple with intricate sculptures and a sacred tortoise pond below.',
			),
		),
		'reach'        => array(
			'air'   => 'Fly into Guwahati (GAU), located roughly 45–60 km from Chandubi Lake and 35 km from Hajo/Sualkuchi.',
			'train' => 'Alight at Guwahati (GHY) or Kamakhya (KYQ) railway stations and hire a local cab for a comfortable loop.',
			'road'  => 'Accessible via NH-17 toward Mirza/Loharghat for Chandubi, or across Saraighat Bridge toward Hajo and Sualkuchi.',
		),
		'tips'         => array(
			'Combine Hajo and Sualkuchi in a half-day north-bank circuit, and dedicate a full day or overnight camp to Chandubi.',
			'Carry cash in small denominations for country-boat rentals, village markets, and handloom cooperative purchases.',
			'Visit Sualkuchi during morning hours when looms are active and artisans are happy to demonstrate weaving techniques.',
			'Keep mosquito repellent handy if staying overnight in lakeside eco-cottages near Chandubi forest.',
		),
		'itinerary'    => array(
			array(
				'day'   => 'Day 01',
				'title' => 'Sualkuchi Silk Looms & Hajo Heritage Loop',
				'desc'  => 'Cross the Brahmaputra via Saraighat Bridge to Sualkuchi to watch master weavers craft golden Muga silk. Continue to Hajo to visit the ancient Hayagriva Madhava Temple and Powa Mecca before returning or checking into a countryside lodge.',
			),
			array(
				'day'   => 'Day 02',
				'title' => 'Chandubi Lake Boating & Garo Foothills',
				'desc'  => 'Drive through misty sal forests to Chandubi Lake. Glide across the calm lagoon in a wooden country boat, walk across bamboo suspension bridges, and enjoy a freshly prepared Rabha tribal lunch by the water.',
			),
			array(
				'day'   => 'Day 03',
				'title' => 'Dawn Birding, Village Trails & Return',
				'desc'  => 'Wake up to mist rising off the lagoon for early-morning birdwatching and village nature walks along the Kulsi river belt before a relaxed drive back to Guwahati.',
			),
		),
		'seasons'      => array(
			array(
				'period' => 'Oct – Feb (Peak Season)',
				'temp'   => '10°C – 23°C • Misty & Calm',
				'desc'   => 'Best months for Chandubi lakeside camping, migratory bird sightings, and the annual Chandubi Festival in January.',
			),
			array(
				'period' => 'Mar – May (Spring & Festivals)',
				'temp'   => '19°C – 32°C • Breezy Mornings',
				'desc'   => 'Lush forest canopies and active handloom workshops in Sualkuchi; pleasant for morning boat rides and temple visits.',
			),
			array(
				'period' => 'Jun – Sep (Lush Monsoon)',
				'temp'   => '24°C – 31°C • Heavy Rains',
				'desc'   => 'Chandubi’s forest trails turn deeply verdant, though heavy showers can limit country-boat excursions.',
			),
		),
		'stays'        => array(
			'Chandubi Lakeside Eco-Camps — Bamboo and timber cottages nestled amid sal trees right beside the lagoon.',
			'North Guwahati Riverside Homestays — Peaceful rural retreats convenient for early morning Hajo and Sualkuchi tours.',
			'Loharghat Forest Lodges — Rustic nature stays offering guided village walks and bonfire evenings.',
		),
		'cuisine'      => array(
			'Rabha & Bodo Tribal Platter — Bamboo-steamed fish, wild fern greens (Dhekia Xaak), and aromatic sticky rice.',
			'Tenga Fish & Black Sesame Curry — Tangy river-catch curries paired with locally harvested vegetables.',
			'Sualkuchi Pitha & Red Tea — Freshly brewed Assam black tea served with coconut-stuffed rice cakes.',
		),
	),
	'jorhat'              => array(
		'name'         => 'Jorhat – Tea Gardens & Heritage',
		'short_name'   => 'Jorhat',
		'category'     => 'Tea & River Islands',
		'hero_image'   => 'jorhat.jpg',
		'subtitle'     => 'Upper Assam’s cultural and tea capital—stay in heritage planter bungalows, tour manicured tea estates, and step into the world’s oldest tea research center.',
		'best_time'    => 'Oct – Mar',
		'duration'     => '2–3 Days',
		'budget'       => 'From ₹11,500',
		'nearest_hub'  => 'Jorhat Airport (JRH)',
		'overview'     => array(
			'Once the last capital of the Ahom Kingdom, Jorhat is celebrated across India as the Tea Capital of the World. Rolling emerald tea bushes stretch to the horizon, punctuated by century-old colonial bungalows and quiet country lanes.',
			'Beyond tea tasting and estate walks, Jorhat serves as the primary river gateway to Majuli Island and is home to the Hoollongapar Gibbon Sanctuary, India’s only dedicated gibbon reserve.',
		),
		'highlights'   => array(
			array(
				'title' => 'Heritage Tea Bungalows',
				'desc'  => 'Unwind in restored planter residences surrounded by lush single-origin Assam tea gardens.',
			),
			array(
				'title' => 'Tocklai Tea Research Institute',
				'desc'  => 'Discover over a century of tea science, cultivar cultivation, and orthodox tea tasting sessions.',
			),
			array(
				'title' => 'Hoollongapar Gibbon Sanctuary',
				'desc'  => 'Track India’s only ape—the Western Hoolock Gibbon—along peaceful evergreen forest trails.',
			),
			array(
				'title' => 'Gateway to Majuli',
				'desc'  => 'Board morning ferries from Nimati Ghat just 15 km away to cross the Brahmaputra to Majuli.',
			),
		),
		'attractions'  => array(
			array(
				'name'  => 'Cinnamora & Kaziranga Golf Tea Estates',
				'tag'   => 'Tea Heritage',
				'image' => 'jorhat.jpg',
				'desc'  => 'Walk through Assam’s pioneering 19th-century tea gardens and enjoy freshly brewed second-flush orthodox tea.',
			),
			array(
				'name'  => 'Tocklai Tea Research Institute',
				'tag'   => 'Research & Tasting',
				'image' => 'about.jpg',
				'desc'  => 'Founded in 1911, offering guided insights into Assam tea processing, aroma grading, and history.',
			),
			array(
				'name'  => 'Hoollongapar Gibbon Sanctuary',
				'tag'   => 'Wildlife Reserve',
				'image' => 'museum.jpg',
				'desc'  => 'A biodiversity-rich rainforest pocket sheltering hoolock gibbons, capped langurs, and hornbills.',
			),
		),
		'reach'        => array(
			'air'   => 'Jorhat Airport (Rowriah – JRH) has regular flights from Kolkata, Delhi, and Guwahati, just 7 km from town.',
			'train' => 'Jorhat Town (JTTN) and nearby Mariani Junction (MXN) link Upper Assam with Guwahati via Jan Shatabdi and express trains.',
			'road'  => 'Located on NH-37 (NH-715), roughly 300 km east of Guwahati (6–7 hours by road via Kaziranga).',
		),
		'tips'         => array(
			'Schedule tea factory tours between March and November when plucking and withering operations are in full swing.',
			'Start early (6:00 AM) for Hoollongapar Gibbon Sanctuary when gibbon calls echo across the canopy.',
			'Pre-arrange heritage tea bungalow stays during winter (Dec–Jan) as boutique rooms fill up quickly.',
			'Pair Jorhat with a 2-night Majuli extension via Nimati Ghat ferry for a complete Upper Assam experience.',
		),
		'itinerary'    => array(
			array(
				'day'   => 'Day 01',
				'title' => 'Tea Bungalow Check-In & Tocklai Tasting',
				'desc'  => 'Arrive in Jorhat and settle into a heritage tea planter’s bungalow. Spend the afternoon at the historic Tocklai Tea Research Institute learning cultivar science and sampling single-origin orthodox teas.',
			),
			array(
				'day'   => 'Day 02',
				'title' => 'Hoollongapar Gibbon Sanctuary & Estate Walk',
				'desc'  => 'Venture out at dawn into Hoollongapar Gibbon Sanctuary with a forest tracker to spot Western Hoolock Gibbon families. Return for a guided walk through manicured Cinnamora tea gardens and high tea on the veranda.',
			),
			array(
				'day'   => 'Day 03',
				'title' => 'Thengal Manor, Gymkhana Club & Nimati Ghat',
				'desc'  => 'Visit the 19th-century Jorhat Gymkhana Club and Lachit Borphukan’s Maidam, then head toward Nimati Ghat for a scenic Brahmaputra sunset or onward ferry to Majuli.',
			),
		),
		'seasons'      => array(
			array(
				'period' => 'Oct – Feb (Peak Season)',
				'temp'   => '9°C – 23°C • Cool & Misty',
				'desc'   => 'Crisp winter mornings in heritage bungalows, clear forest trails at Gibbon Sanctuary, and vibrant Assam Tea Festival.',
			),
			array(
				'period' => 'Mar – May (Spring & Festivals)',
				'temp'   => '18°C – 31°C • First & Second Flush',
				'desc'   => 'The prized First and Second Flush tea harvests bring tea gardens and factories to life with fresh aroma.',
			),
			array(
				'period' => 'Jun – Sep (Lush Monsoon)',
				'temp'   => '24°C – 32°C • Emerald Estates',
				'desc'   => 'Monsoon showers turn Upper Assam’s tea estates dazzlingly green—ideal for slow, cozy heritage bungalow retreats.',
			),
		),
		'stays'        => array(
			'Heritage Tea Planter Bungalows — Century-old timber-and-veranda estates offering private lawns and butler service.',
			'Boutique Manor Properties — Restored Assamese noble residences with curated cultural evenings.',
			'Jorhat Town Boutique Hotels — Clean, comfortable stays near Rowriah Airport and Nimati Ghat road.',
		),
		'cuisine'      => array(
			'Planter’s Veranda High Tea — Single-estate second-flush Assam orthodox tea with freshly baked scones and local savories.',
			'Upper Assam Ahom Thali — Joha rice, Khorisa (fermented bamboo shoot) pork or fish, and sesame-infused greens.',
			'Khar & Aloo Pitika — Comforting traditional starters prepared with organic kitchen-garden herbs.',
		),
	),
	'sivasagar'           => array(
		'name'         => 'Sivasagar – Ahom Kingdom Monuments',
		'short_name'   => 'Sivasagar',
		'category'     => 'Heritage & Temples',
		'hero_image'   => 'kalakshetra.jpg',
		'subtitle'     => 'Walk through 600 years of Ahom royal grandeur—explore Asia’s oldest amphitheater Rang Ghar, secret-tunnel palaces, and sacred lakeside temples.',
		'best_time'    => 'Oct – Mar',
		'duration'     => '2 Days',
		'budget'       => 'From ₹10,500',
		'nearest_hub'  => 'Jorhat Airport (55 km) / Dibrugarh (80 km)',
		'overview'     => array(
			'Sivasagar, formerly known as Rangpur, was the proud capital of the mighty Ahom dynasty that ruled Assam for six centuries. Centered around the vast man-made Borpukhuri tank, the town is an open-air museum of brick-and-mortar architectural marvels.',
			'Every monument tells a story of royal engineering—from the two-storied royal sports pavilion Rang Ghar to the multi-level Talatal Ghar and the towering Sivadol temple.',
		),
		'highlights'   => array(
			array(
				'title' => 'Rang Ghar Royal Pavilion',
				'desc'  => 'Admire Asia’s oldest surviving amphitheater built by Swargadeo Pramatta Singha in 1746.',
			),
			array(
				'title' => 'Talatal & Kareng Ghar',
				'desc'  => 'Explore Ahom royal palaces famed for symmetrical arches, secret passages, and underground levels.',
			),
			array(
				'title' => 'Sivadol & Borpukhuri Tank',
				'desc'  => 'Visit one of India’s tallest Shiva temples standing beside the tranquil 18th-century Sivasagar tank.',
			),
			array(
				'title' => 'Charaideo Maidams (UNESCO)',
				'desc'  => 'Drive 30 km to the sacred burial mounds of Ahom kings, often called the Pyramids of Assam.',
			),
		),
		'attractions'  => array(
			array(
				'name'  => 'Rang Ghar',
				'tag'   => 'Ahom Amphitheater',
				'image' => 'kalakshetra.jpg',
				'desc'  => 'An iconic red-brick royal pavilion shaped like an inverted Ahom boat, overlooking lush lawns.',
			),
			array(
				'name'  => 'Talatal Ghar & Kareng Ghar',
				'tag'   => 'Royal Palaces',
				'image' => 'museum.jpg',
				'desc'  => 'Grand 18th-century Ahom fortifications showcasing indigenous mortar craftsmanship and royal quarters.',
			),
			array(
				'name'  => 'Sivadol & Charaideo Maidams',
				'tag'   => 'UNESCO & Temple',
				'image' => 'kamrup.jpg',
				'desc'  => 'Combine the golden-domed Sivadol shrine with the newly inscribed UNESCO World Heritage Maidams at Charaideo.',
			),
		),
		'reach'        => array(
			'air'   => 'Nearest airports are Jorhat (JRH, 55 km) and Dibrugarh (DIB, 80 km), both connected to Guwahati, Kolkata, and Delhi.',
			'train' => 'Sivasagar Town (SRTN) and Simaluguri Junction (SLGR, 16 km) receive regular trains from Guwahati and Dibrugarh.',
			'road'  => 'Smooth highway connectivity along NH-37, around 1.5 hours from Jorhat and 7.5 hours from Guwahati.',
		),
		'tips'         => array(
			'Hire an approved local heritage guide at Rang Ghar and Talatal Ghar to appreciate the hidden Ahom engineering details.',
			'Visit Charaideo Maidams in the late afternoon for soft golden light across the manicured grassy mounds.',
			'Check Shivaratri festival dates (Feb/Mar) if you wish to witness vibrant fairs around Sivadol—book hotels early.',
			'Carry sunglasses and water while exploring the open palace courtyards between late morning and 3:00 PM.',
		),
		'itinerary'    => array(
			array(
				'day'   => 'Day 01',
				'title' => 'Rang Ghar, Talatal Ghar & Borpukhuri Tank',
				'desc'  => 'Explore the royal sports pavilion Rang Ghar and the multi-level Talatal Ghar fortress with a local historian. Spend sunset walking along the serene banks of Borpukhuri Tank beside the towering Sivadol Temple.',
			),
			array(
				'day'   => 'Day 02',
				'title' => 'Charaideo Maidams (UNESCO) & Kareng Ghar',
				'desc'  => 'Drive to Charaideo to marvel at the sacred royal burial mounds of the Ahom kings, often called the Pyramids of Assam. On the return leg, tour the seven-storied Kareng Ghar palace at Gargaon.',
			),
			array(
				'day'   => 'Day 03',
				'title' => 'Joysagar Tank, Tai Ahom Museum & Departure',
				'desc'  => 'Visit India’s largest man-made lake, Joysagar Tank, and browse rare Ahom manuscripts, royal armor, and coins at the Tai Ahom Museum before heading onward to Jorhat or Dibrugarh.',
			),
		),
		'seasons'      => array(
			array(
				'period' => 'Oct – Feb (Peak Season)',
				'temp'   => '10°C – 24°C • Golden & Pleasant',
				'desc'   => 'Comfortable daytime sunshine for walking open palace grounds, royal tanks, and the grassy hills of Charaideo.',
			),
			array(
				'period' => 'Mar – May (Spring & Festivals)',
				'temp'   => '19°C – 31°C • Cultural Season',
				'desc'   => 'Maha Shivaratri Mela at Sivadol and Me-Dam-Me-Phi celebrations showcase vibrant Tai-Ahom traditions.',
			),
			array(
				'period' => 'Jun – Sep (Lush Monsoon)',
				'temp'   => '24°C – 32°C • Verdant Lawns',
				'desc'   => 'Rain-washed red-brick monuments stand out vividly against lush green lawns, with fewer crowds at heritage sites.',
			),
		),
		'stays'        => array(
			'Borpukhuri Lakeside Boutique Hotels — Well-appointed stays within walking distance of Sivadol and town markets.',
			'Heritage-Inspired Guest Houses — Quiet family-run properties offering warm Upper Assam hospitality.',
			'Nearby Tea Estate Retreats — Luxury plantation bungalows within a 35–45 minute drive of Sivasagar monuments.',
		),
		'cuisine'      => array(
			'Traditional Tai-Ahom Feast — Sticky Bora rice, smoked meats with bamboo shoots, and herbal fish stews.',
			'Koldil (Banana Blossom) & Duck — Rich regional curries slow-cooked with black pepper and local spices.',
			'Jolpan & Komal Chaul — Soft magic rice served with jaggery, cream, and roasted sesame.',
		),
	),
	'majuli'              => array(
		'name'         => 'Majuli – World’s Largest River Island',
		'short_name'   => 'Majuli',
		'category'     => 'Tea & River Islands',
		'hero_image'   => 'brahmaputra.jpg',
		'subtitle'     => 'Cross the mighty Brahmaputra by ferry to discover centuries-old Neo-Vaishnavite Satras, traditional mask-making artisans, and serene bamboo stilt villages.',
		'best_time'    => 'Oct – Mar',
		'duration'     => '2–3 Days',
		'budget'       => 'From ₹12,000',
		'nearest_hub'  => 'Jorhat Airport + Nimati Ghat Ferry',
		'overview'     => array(
			'Cradled in the sweeping currents of the Brahmaputra River, Majuli is the world’s largest inhabited river island and the spiritual nerve center of Assamese Neo-Vaishnavite culture founded by Srimanta Sankardev.',
			'Life here moves at the unhurried rhythm of ferry bells, cycling trails through mustard fields, Mising tribal villages, and hypnotic Sattriya dance and Bhaona performances inside ancient monasteries.',
		),
		'highlights'   => array(
			array(
				'title' => 'Ancient Vaishnavite Satras',
				'desc'  => 'Experience living heritage at Kamalabari, Auniati, and Dakhinpat Satras with monk-led prayers.',
			),
			array(
				'title' => 'Samaguri Mask-Making Art',
				'desc'  => 'Meet master craftsmen sculpting expressive bamboo-and-clay masks used in traditional Bhaona theater.',
			),
			array(
				'title' => 'Mising Tribal Hospitality',
				'desc'  => 'Stay in eco-friendly bamboo cottages, taste Apong rice beer, and see vibrant handwoven textiles.',
			),
			array(
				'title' => 'Brahmaputra Ferry & Sunsets',
				'desc'  => 'Sail across vast river sandbars and watch flocks of migratory birds against glowing skies.',
			),
		),
		'attractions'  => array(
			array(
				'name'  => 'Auniati & Kamalabari Satras',
				'tag'   => 'Monastic Heritage',
				'image' => 'brahmaputra.jpg',
				'desc'  => 'Centuries-old cultural monasteries preserving Assamese manuscripts, Sattriya dance, and devotional music.',
			),
			array(
				'name'  => 'Samaguri Satra Mask Craft',
				'tag'   => 'Artisan Workshop',
				'image' => 'kalakshetra.jpg',
				'desc'  => 'Watch intricate mythological masks crafted from bamboo strips, river clay, and natural pigments.',
			),
			array(
				'name'  => 'Salmora Pottery & Mising Villages',
				'tag'   => 'Village Life',
				'image' => 'about.jpg',
				'desc'  => 'Explore riverside potter communities shaping clay without a potter’s wheel and elevated bamboo chang-ghars.',
			),
		),
		'reach'        => array(
			'air'   => 'Fly to Jorhat Airport (JRH), drive 20 km to Nimati Ghat, and take the 1–1.5 hour Ro-Pax or passenger ferry to Kamalabari/Aphalamukh.',
			'train' => 'Arrive at Jorhat Town (JTTN) or Mariani (MXN), then transfer by cab to Nimati Ghat for the Brahmaputra ferry crossing.',
			'road'  => 'Private vehicles can board the Ro-Pax ferry from Nimati Ghat (advance slot recommended) or reach via North Lakhimpur.',
		),
		'tips'         => array(
			'Check Nimati Ghat ferry timings in advance—last public ferries usually depart around 3:30 PM to 4:00 PM.',
			'Rent a bicycle or e-rickshaw on the island for the most authentic way to explore Satras and wetlands.',
			'Plan around Raas Mahotsav in November for unforgettable three-day classical dance and drama performances.',
			'Carry cash as ATMs are limited to Garamur and Kamalabari centers and mobile data can be patchy near riverbanks.',
		),
		'itinerary'    => array(
			array(
				'day'   => 'Day 01',
				'title' => 'Brahmaputra Ferry & Kamalabari Satra Prayers',
				'desc'  => 'Board the morning ferry from Nimati Ghat across the Brahmaputra to Majuli. Check into a bamboo eco-cottage, then attend evening devotional music and Sattriya dance recitals at Kamalabari and Auniati Satras.',
			),
			array(
				'day'   => 'Day 02',
				'title' => 'Samaguri Mask-Making & Mising Stilt Villages',
				'desc'  => 'Cycle along quiet village lanes to Samaguri Satra to witness traditional clay-and-bamboo mask making. In the afternoon, visit Salmora’s riverside potters and share a Mising tribal lunch in a raised bamboo chang-ghar.',
			),
			array(
				'day'   => 'Day 03',
				'title' => 'Sunrise Wetlands, Cycling & Return Ferry',
				'desc'  => 'Spot migratory waterbirds along Majuli’s misty beels at sunrise, pick up handwoven Mising textiles, and catch the afternoon ferry back to Jorhat.',
			),
		),
		'seasons'      => array(
			array(
				'period' => 'Oct – Feb (Peak Season)',
				'temp'   => '9°C – 23°C • Dry & Festive',
				'desc'   => 'Prime season with smooth ferry crossings, migratory birds, and the iconic Raas Mahotsav festival in November.',
			),
			array(
				'period' => 'Mar – May (Spring & Festivals)',
				'temp'   => '19°C – 31°C • Green Sandbars',
				'desc'   => 'Ali-Aye-Ligang (Mising spring festival) and Palnaam bring rhythmic folk dances and vibrant village hospitality.',
			),
			array(
				'period' => 'Jun – Sep (Lush Monsoon)',
				'temp'   => '24°C – 32°C • High River',
				'desc'   => 'Monsoon floods reshape the riverbanks and ferry schedules can be weather-dependent; best suited for experienced travelers.',
			),
		),
		'stays'        => array(
			'Eco-Friendly Bamboo Cottages — Elevated Mising-style chang-ghar retreats surrounded by mustard fields and wetlands.',
			'Garamur & Kamalabari Heritage Homestays — Intimate family-hosted stays close to major Vaishnavite Satras.',
			'Riverbank Tented Camps (Winter) — Seasonal luxury glamping setups overlooking Brahmaputra sandbars.',
		),
		'cuisine'      => array(
			'Mising Khorika (Smoked Delicacies) — Fire-roasted river fish and spiced meats cooked inside bamboo hollows (Sungat Diya).',
			'Apong (Traditional Rice Beer) — Mild, sweet-earthy fermented rice brew served in Mising households.',
			'Satra Vegetarian Bhog — Simple, soulful Assamese meals of dal, papaya khar, and steamed rice.',
		),
	),
	'kaziranga'           => array(
		'name'         => 'Kaziranga & Pobitora Wildlife',
		'short_name'   => 'Kaziranga',
		'category'     => 'Wildlife & Nature',
		'hero_image'   => 'museum.jpg',
		'subtitle'     => 'Track the iconic Greater One-Horned Rhinoceros across UNESCO-listed tall elephant grasslands, misty wetlands, and thrilling dawn jeep safaris.',
		'best_time'    => 'Nov – Apr',
		'duration'     => '2–3 Days',
		'budget'       => 'From ₹13,500',
		'nearest_hub'  => 'Guwahati (195 km) / Jorhat (95 km)',
		'overview'     => array(
			'A UNESCO World Heritage Site and one of Asia’s greatest conservation triumphs, Kaziranga National Park shelters two-thirds of the world’s Greater One-Horned Rhinoceroses alongside wild water buffaloes, swamp deer, elephants, and Royal Bengal tigers.',
			'Paired with Pobitora Wildlife Sanctuary near Guwahati—which boasts the highest rhino density per square kilometer—Assam offers unmatched wildlife encounters across misty floodplains.',
		),
		'highlights'   => array(
			array(
				'title' => 'Dawn Elephant & Jeep Safaris',
				'desc'  => 'Explore Central (Kohora), Western (Bagori), and Eastern (Agaratoli) ranges with certified naturalists.',
			),
			array(
				'title' => 'One-Horned Rhino Encounters',
				'desc'  => 'Spot herds of rhinos grazing in misty grasslands at both Kaziranga and Pobitora.',
			),
			array(
				'title' => 'Birding & Orchid Biodiversity',
				'desc'  => 'Over 480 bird species plus the Kaziranga National Orchid & Biodiversity Park in Kohora.',
			),
			array(
				'title' => 'Eco-Lodges & Tea Fringe',
				'desc'  => 'Stay in serene jungle resorts bordered by Karbi Anglong hills and organic tea gardens.',
			),
		),
		'attractions'  => array(
			array(
				'name'  => 'Kaziranga Central & Western Ranges',
				'tag'   => 'UNESCO Safari',
				'image' => 'museum.jpg',
				'desc'  => 'Kohora and Bagori ranges deliver prime sightings of rhinos, wild elephants, barasingha, and hornbills.',
			),
			array(
				'name'  => 'Kaziranga Orchid & Biodiversity Park',
				'tag'   => 'Botanical Heritage',
				'image' => 'jorhat.jpg',
				'desc'  => 'India’s largest orchid conservatory showcasing 500+ wild Northeast orchids, folk dances, and local rice varieties.',
			),
			array(
				'name'  => 'Pobitora Wildlife Sanctuary',
				'tag'   => 'High Rhino Density',
				'image' => 'about.jpg',
				'desc'  => 'Just 48 km from Guwahati, ideal for a crisp morning jeep safari with guaranteed close-range rhino sightings.',
			),
		),
		'reach'        => array(
			'air'   => 'Jorhat Airport (JRH, 95 km / 2 hrs) is closest; Guwahati Airport (GAU, 215 km / 4.5 hrs) offers the widest flight network.',
			'train' => 'Furkating Junction (FKG, 75 km) and Guwahati (GHY) are the major railheads serving Kaziranga.',
			'road'  => 'Direct highway access via NH-715 (old NH-37) from Guwahati, Tezpur, and Jorhat right to Kohora.',
		),
		'tips'         => array(
			'Kaziranga National Park remains closed during monsoon (typically May to October); plan safaris between November and April.',
			'Book morning elephant safaris and afternoon jeep permits at least 2–3 weeks in advance during peak winter months.',
			'Wear neutral, earthy-toned layers and carry warm fleece for open-jeep safaris at 5:30 AM.',
			'Avoid flash photography and maintain silence near wildlife corridors—our local guides handle all range permits.',
		),
		'itinerary'    => array(
			array(
				'day'   => 'Day 01',
				'title' => 'Arrival in Kohora & Orchid Park Cultural Evening',
				'desc'  => 'Drive through scenic tea gardens to your jungle eco-lodge near Kohora. Spend the afternoon at the Kaziranga National Orchid & Biodiversity Park and enjoy an evening Bihu and bamboo dance performance.',
			),
			array(
				'day'   => 'Day 02',
				'title' => 'Dawn Elephant Safari & Central/Western Range Jeep',
				'desc'  => 'Embark on a 5:30 AM elephant-back safari through misty elephant grass for close rhino sightings, followed by an afternoon jeep safari across the Kohora (Central) or Bagori (Western) wetland corridors.',
			),
			array(
				'day'   => 'Day 03',
				'title' => 'Agaratoli Birding Safari & Tea Garden Drive',
				'desc'  => 'Explore the Eastern Range (Agaratoli) famous for pelicans, hornbills, and swamp deer, or stop at Hathikuli organic tea estate before your onward transfer to Guwahati or Jorhat.',
			),
		),
		'seasons'      => array(
			array(
				'period' => 'Oct – Feb (Peak Season)',
				'temp'   => '8°C – 23°C • Prime Safari Window',
				'desc'   => 'Park opens Nov 1; crisp mornings, receding floodplains, and high wildlife visibility across all four ranges.',
			),
			array(
				'period' => 'Mar – May (Spring & Festivals)',
				'temp'   => '18°C – 32°C • Clear Grasslands',
				'desc'   => 'Controlled grass burning creates wide sightlines for rhinos and tigers until park closure around early May.',
			),
			array(
				'period' => 'Jun – Sep (Lush Monsoon)',
				'temp'   => '25°C – 33°C • Park Closed',
				'desc'   => 'Core safari zones remain closed due to annual Brahmaputra flooding; Orchid Park and fringe tea lodges stay open.',
			),
		),
		'stays'        => array(
			'Luxury Wildlife Eco-Resorts (Kohora) — Forest-fringed cottages with naturalists, infinity pools, and bonfire dining.',
			'Boutique Tea-Fringe Lodges — Quiet hillside retreats bordering Karbi Anglong hills and organic tea gardens.',
			'Bagori & Burapahar Safari Camps — Intimate lodges ideal for photographers targeting the Western and Eastern ranges.',
		),
		'cuisine'      => array(
			'Karbi & Assamese Ethnic Platter — Bamboo-shoot curries, wild herbs, and slow-cooked country chicken or river fish.',
			'Organic Hathikuli Tea & Honey — Freshly brewed green and black teas harvested right along the park boundary.',
			'Fireside Jungle Thali — Warm Joha rice, Masor Tenga, and roasted brinjal pitika after chilly dawn safaris.',
		),
	),
);

$ae_dest_slug = isset( $_GET['dest'] ) ? sanitize_key( wp_unslash( $_GET['dest'] ) ) : '';
if ( ! $ae_dest_slug && is_singular( array( 'destination', 'top_attraction' ) ) ) {
	$ae_post_slug = get_post_field( 'post_name', get_the_ID() );
	$ae_dest_slug = isset( $ae_destinations[ $ae_post_slug ] ) ? $ae_post_slug : 'kamrup-metropolitan';
}
if ( ! isset( $ae_destinations[ $ae_dest_slug ] ) ) {
	$ae_dest_slug = 'kamrup-metropolitan';
}
$ae_dest_key = $ae_dest_slug;
$ae_dest     = $ae_destinations[ $ae_dest_slug ];
$ae_hero_bg  = $ae_img_uri . $ae_dest['hero_image'];

$ae_custom_overview_html = '';
if ( is_singular( array( 'destination', 'top_attraction' ) ) ) {
	$ae_post_id    = get_the_ID();
	$ae_post_title = get_the_title( $ae_post_id );
	if ( $ae_post_title ) {
		$ae_dest['name']       = $ae_post_title;
		$ae_dest['short_name'] = $ae_post_title;
	}
	if ( has_post_thumbnail( $ae_post_id ) ) {
		$ae_thumb_url = get_the_post_thumbnail_url( $ae_post_id, 'full' );
		if ( $ae_thumb_url ) {
			$ae_hero_bg = $ae_thumb_url;
		}
	}
	if ( has_excerpt( $ae_post_id ) ) {
		$ae_dest['subtitle'] = get_the_excerpt( $ae_post_id );
	}
	$ae_tax   = is_singular( 'top_attraction' ) ? 'attraction_category' : 'destination_category';
	$ae_terms = get_the_terms( $ae_post_id, $ae_tax );
	if ( ! empty( $ae_terms ) && ! is_wp_error( $ae_terms ) ) {
		$ae_dest['category'] = $ae_terms[0]->name;
	}
	$ae_raw_content = trim( get_post_field( 'post_content', $ae_post_id ) );
	if ( '' !== $ae_raw_content ) {
		$ae_custom_overview_html = apply_filters( 'the_content', $ae_raw_content );
	}

	$ae_meta_map = array(
		'best_time'   => '_ae_best_time',
		'duration'    => '_ae_duration',
		'budget'      => '_ae_budget',
		'nearest_hub' => '_ae_nearest_hub',
	);
	foreach ( $ae_meta_map as $ae_k => $ae_mk ) {
		$ae_val = get_post_meta( $ae_post_id, $ae_mk, true );
		if ( '' !== $ae_val ) {
			$ae_dest[ $ae_k ] = $ae_val;
		}
	}

	$ae_meta_highlights = trim( (string) get_post_meta( $ae_post_id, '_ae_highlights', true ) );
	if ( '' !== $ae_meta_highlights ) {
		$ae_parsed_highlights = array();
		foreach ( preg_split( '/\r\n|\r|\n/', $ae_meta_highlights ) as $ae_line ) {
			$ae_line = trim( $ae_line );
			if ( '' === $ae_line ) {
				continue;
			}
			$ae_parts = explode( '|', $ae_line, 2 );
			$ae_parsed_highlights[] = array(
				'title' => trim( $ae_parts[0] ),
				'desc'  => isset( $ae_parts[1] ) ? trim( $ae_parts[1] ) : '',
			);
		}
		if ( ! empty( $ae_parsed_highlights ) ) {
			$ae_dest['highlights'] = $ae_parsed_highlights;
		}
	}

	foreach ( array( 'air' => '_ae_reach_air', 'train' => '_ae_reach_train', 'road' => '_ae_reach_road' ) as $ae_rk => $ae_rmk ) {
		$ae_rval = trim( (string) get_post_meta( $ae_post_id, $ae_rmk, true ) );
		if ( '' !== $ae_rval ) {
			$ae_dest['reach'][ $ae_rk ] = $ae_rval;
		}
	}

	$ae_hl_list = get_post_meta( $ae_post_id, '_ae_highlights_list', true );
	if ( is_array( $ae_hl_list ) && ! empty( $ae_hl_list ) ) {
		$ae_dest['highlights'] = $ae_hl_list;
	}

	$ae_it_list = get_post_meta( $ae_post_id, '_ae_itinerary_list', true );
	if ( is_array( $ae_it_list ) && ! empty( $ae_it_list ) ) {
		$ae_dest['itinerary'] = $ae_it_list;
	}

	$ae_seasons_list = get_post_meta( $ae_post_id, '_ae_seasons_list', true );
	if ( is_array( $ae_seasons_list ) && ! empty( $ae_seasons_list ) ) {
		$ae_dest['seasons'] = $ae_seasons_list;
	}

	$ae_faqs_list = get_post_meta( $ae_post_id, '_ae_faqs_list', true );
	if ( is_array( $ae_faqs_list ) && ! empty( $ae_faqs_list ) ) {
		$ae_custom_faqs = $ae_faqs_list;
	}

	$ae_gal_raw = trim( (string) get_post_meta( $ae_post_id, '_ae_gallery_ids', true ) );
	if ( '' !== $ae_gal_raw ) {
		$ae_custom_gallery = array();
		foreach ( array_filter( array_map( 'absint', explode( ',', $ae_gal_raw ) ) ) as $ae_gid ) {
			$ae_gurl = wp_get_attachment_image_url( $ae_gid, 'large' );
			if ( $ae_gurl ) {
				$ae_gcap = wp_get_attachment_caption( $ae_gid );
				$ae_custom_gallery[] = array(
					'src' => $ae_gurl,
					'cap' => $ae_gcap ? $ae_gcap : get_the_title( $ae_gid ),
				);
			}
		}
	}
}

$ae_related_destinations = array();
foreach ( $ae_destinations as $ae_rel_key => $ae_rel_item ) {
	if ( $ae_rel_key !== $ae_dest_slug ) {
		$ae_related_destinations[ $ae_rel_key ] = $ae_rel_item;
	}
	if ( count( $ae_related_destinations ) >= 3 ) {
		break;
	}
}
?>

<main id="primary" class="site-main ae-sdest-page">

	<!-- 1. Hero Banner -->
	<section class="ae-sdest-hero" style="background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.86) 0%, rgba(15, 23, 42, 0.62) 55%, rgba(15, 23, 42, 0.82) 100%), url('<?php echo esc_url( $ae_hero_bg ); ?>');">
		<div class="ae-sdest-hero__overlay"></div>
		<div class="ae-container ae-sdest-hero__inner">
			<h1 class="ae-sdest-hero__title"><?php echo esc_html( $ae_dest['name'] ); ?></h1>
			<p class="ae-sdest-hero__subtitle"><?php echo esc_html( $ae_dest['subtitle'] ); ?></p>

			<div class="ae-sdest-hero__actions">
				<a href="#ae-sdest-inquiry" class="ae-btn ae-btn-primary"><?php esc_html_e( 'Plan This Trip →', 'assam-explorer' ); ?></a>
				<a href="#ae-sdest-spots" class="ae-btn ae-btn-outline"><?php esc_html_e( 'Top Attractions', 'assam-explorer' ); ?></a>
			</div>
		</div>
	</section>

	<!-- 3. Main Content -->
	<section class="ae-section ae-sdest-body">
		<div class="ae-container">
			<div class="ae-sdest-layout">

				<!-- Left Main Column -->
				<div class="ae-sdest-main">

					<!-- Overview & Why Visit -->
					<div class="ae-sdest-block">
						<span class="ae-eyebrow"><?php esc_html_e( 'DESTINATION OVERVIEW', 'assam-explorer' ); ?></span>
						<h2 class="ae-sdest-heading"><?php echo esc_html( sprintf( __( 'Why Visit %s', 'assam-explorer' ), $ae_dest['short_name'] ) ); ?></h2>
						<div class="ae-sdest-prose">
							<?php if ( ! empty( $ae_custom_overview_html ) ) : ?>
								<?php echo wp_kses_post( $ae_custom_overview_html ); ?>
							<?php else : ?>
								<?php foreach ( $ae_dest['overview'] as $ae_paragraph ) : ?>
									<p><?php echo esc_html( $ae_paragraph ); ?></p>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>

						<h3 class="ae-sdest-subheading" style="margin: 24px 0 12px; font-size: 1.15rem; font-weight: 700; color: var(--ae-dark, #1e293b);"><?php esc_html_e( 'Key Highlights', 'assam-explorer' ); ?></h3>
						<div class="ae-sdest-highlights">
							<?php foreach ( $ae_dest['highlights'] as $ae_item ) : ?>
								<div class="ae-sdest-highlight-item">
									<span class="ae-sdest-highlight-item__check" aria-hidden="true"><i class="fa-solid fa-circle-chevron-right"></i></span>
									<p class="ae-highlight-line"><strong><?php echo esc_html( $ae_item['title'] ); ?>:</strong> <?php echo esc_html( $ae_item['desc'] ); ?></p>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- Destination Gallery (2 Images Per Row + Lightbox) -->
					<div class="ae-sdest-block">
						<span class="ae-eyebrow"><?php esc_html_e( 'PHOTO GALLERY', 'assam-explorer' ); ?></span>
						<h2 class="ae-sdest-heading"><?php echo esc_html( sprintf( __( '%s Photo Gallery', 'assam-explorer' ), $ae_dest['short_name'] ) ); ?></h2>
						<?php
						$ae_gallery_imgs = ! empty( $ae_custom_gallery ) ? $ae_custom_gallery : array(
							array( 'src' => $ae_img_uri . $ae_dest['hero_image'], 'cap' => $ae_dest['name'] . ' — Scenic View' ),
							array( 'src' => $ae_img_uri . 'brahmaputra.jpg', 'cap' => 'Brahmaputra Riverfront & Sunset Cruise' ),
							array( 'src' => $ae_img_uri . 'jorhat.jpg', 'cap' => 'Lush Assam Tea Estates & Countryside' ),
							array( 'src' => $ae_img_uri . 'kalakshetra.jpg', 'cap' => 'Assam Cultural & Architectural Heritage' ),
							array( 'src' => $ae_img_uri . 'about.jpg', 'cap' => 'Misty Valleys & Rural Assam Trails' ),
							array( 'src' => $ae_img_uri . 'museum.jpg', 'cap' => 'Royal Ahom Relics & Regional Heritage' ),
						);
						?>
						<div class="ae-sdest-gallery">
							<?php foreach ( $ae_gallery_imgs as $ae_g_idx => $ae_g_img ) : ?>
								<button type="button" class="ae-gallery-item" data-src="<?php echo esc_url( $ae_g_img['src'] ); ?>" data-caption="<?php echo esc_attr( $ae_g_img['cap'] ); ?>" data-index="<?php echo esc_attr( $ae_g_idx ); ?>" aria-label="<?php echo esc_attr( $ae_g_img['cap'] ); ?>">
									<img src="<?php echo esc_url( $ae_g_img['src'] ); ?>" alt="<?php echo esc_attr( $ae_g_img['cap'] ); ?>" loading="lazy">
									<span class="ae-gallery-item__zoom" aria-hidden="true">&#128269;</span>
								</button>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- Top Attractions -->
					<div id="ae-sdest-spots" class="ae-sdest-block">
						<div class="ae-spots-header">
							<div>
								<span class="ae-eyebrow"><?php esc_html_e( 'MUST-SEE LANDMARKS', 'assam-explorer' ); ?></span>
								<h2 class="ae-sdest-heading"><?php echo esc_html( sprintf( __( 'Top Attractions in %s', 'assam-explorer' ), $ae_dest['short_name'] ) ); ?></h2>
							</div>
							<div class="ae-spots-nav" aria-label="<?php esc_attr_e( 'Attraction Carousel Controls', 'assam-explorer' ); ?>">
								<button type="button" class="ae-spots-arrow" data-dir="prev" aria-label="<?php esc_attr_e( 'Previous attraction', 'assam-explorer' ); ?>">&larr;</button>
								<button type="button" class="ae-spots-arrow" data-dir="next" aria-label="<?php esc_attr_e( 'Next attraction', 'assam-explorer' ); ?>">&rarr;</button>
							</div>
						</div>
						<?php
						$ae_related_attractions = array();
						$ae_selected_attr_ids   = ( isset( $ae_post_id ) && $ae_post_id ) ? get_post_meta( $ae_post_id, '_ae_related_attraction_ids', true ) : array();
						$ae_selected_attr_ids   = is_array( $ae_selected_attr_ids ) ? array_values( array_filter( array_map( 'absint', $ae_selected_attr_ids ) ) ) : array();

						if ( ! empty( $ae_selected_attr_ids ) ) {
							$ae_related_attractions = get_posts( array(
								'post_type'      => 'top_attraction',
								'post_status'    => 'publish',
								'post__in'       => $ae_selected_attr_ids,
								'orderby'        => 'post__in',
								'posts_per_page' => -1,
							) );
						} else {
							$ae_related_attractions = get_posts( array(
								'post_type'      => 'top_attraction',
								'post_status'    => 'publish',
								'posts_per_page' => 6,
								'orderby'        => 'date',
								'order'          => 'DESC',
							) );
						}
						?>
						<div class="ae-sdest-spots-grid">
							<?php if ( ! empty( $ae_related_attractions ) ) : ?>
								<?php foreach ( $ae_related_attractions as $ae_attr_post ) :
									$ae_attr_id       = $ae_attr_post->ID;
									$ae_attr_img      = has_post_thumbnail( $ae_attr_id ) ? get_the_post_thumbnail_url( $ae_attr_id, 'large' ) : $ae_img_uri . 'kamrup.jpg';
									$ae_attr_terms    = get_the_terms( $ae_attr_id, 'attraction_category' );
									$ae_attr_tag      = ( ! empty( $ae_attr_terms ) && ! is_wp_error( $ae_attr_terms ) ) ? $ae_attr_terms[0]->name : __( 'Top Attraction', 'assam-explorer' );
									$ae_attr_raw_desc = has_excerpt( $ae_attr_id ) ? get_the_excerpt( $ae_attr_id ) : wp_strip_all_tags( $ae_attr_post->post_content );
									$ae_attr_desc     = $ae_attr_raw_desc ? wp_trim_words( $ae_attr_raw_desc, 18, '...' ) : __( 'Explore timings, highlights, and travel connectivity for this Assam attraction.', 'assam-explorer' );
									$ae_attr_timing   = trim( (string) get_post_meta( $ae_attr_id, '_ae_attr_timings', true ) );
									$ae_attr_loc      = trim( (string) get_post_meta( $ae_attr_id, '_ae_attr_location', true ) );
									?>
									<article class="ae-sdest-spot-card">
										<div class="ae-sdest-spot-card__media">
											<a href="<?php echo esc_url( get_permalink( $ae_attr_id ) ); ?>">
												<img src="<?php echo esc_url( $ae_attr_img ); ?>" alt="<?php echo esc_attr( $ae_attr_post->post_title ); ?>" loading="lazy">
											</a>
											<span class="ae-sdest-spot-card__tag"><?php echo esc_html( $ae_attr_tag ); ?></span>
											<span class="ae-sdest-spot-card__rating">&#9733; 4.8</span>
										</div>
										<div class="ae-sdest-spot-card__body">
											<h3><a href="<?php echo esc_url( get_permalink( $ae_attr_id ) ); ?>" style="color:inherit;text-decoration:none;"><?php echo esc_html( $ae_attr_post->post_title ); ?></a></h3>
											<p><?php echo esc_html( $ae_attr_desc ); ?></p>
											<div class="ae-spot-meta">
												<span>
													<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
													<?php echo esc_html( '' !== $ae_attr_timing ? $ae_attr_timing : '6:00 AM – 6:00 PM' ); ?>
												</span>
												<span>
													<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
													<?php echo esc_html( '' !== $ae_attr_loc ? $ae_attr_loc : $ae_dest['short_name'] ); ?>
												</span>
											</div>
											<a href="<?php echo esc_url( get_permalink( $ae_attr_id ) ); ?>" class="ae-spot-cta"><?php esc_html_e( 'Explore Attraction', 'assam-explorer' ); ?> &rarr;</a>
										</div>
									</article>
								<?php endforeach; ?>
							<?php else : ?>
								<?php foreach ( $ae_dest['attractions'] as $ae_spot ) : ?>
									<article class="ae-sdest-spot-card">
										<div class="ae-sdest-spot-card__media">
											<img src="<?php echo esc_url( $ae_img_uri . $ae_spot['image'] ); ?>" alt="<?php echo esc_attr( $ae_spot['name'] ); ?>" loading="lazy">
											<span class="ae-sdest-spot-card__tag"><?php echo esc_html( $ae_spot['tag'] ); ?></span>
											<span class="ae-sdest-spot-card__rating">&#9733; <?php echo esc_html( ! empty( $ae_spot['rating'] ) ? $ae_spot['rating'] : '4.8' ); ?></span>
										</div>
										<div class="ae-sdest-spot-card__body">
											<h3><?php echo esc_html( $ae_spot['name'] ); ?></h3>
											<p><?php echo esc_html( $ae_spot['desc'] ); ?></p>
											<div class="ae-spot-meta">
												<span>
													<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
													<?php echo esc_html( ! empty( $ae_spot['timing'] ) ? $ae_spot['timing'] : '6:00 AM – 6:00 PM' ); ?>
												</span>
												<span>
													<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
													<?php echo esc_html( $ae_dest['short_name'] ); ?>
												</span>
											</div>
											<a href="#ae-sdest-inquiry" class="ae-spot-cta"><?php esc_html_e( 'Include in My Trip', 'assam-explorer' ); ?> &rarr;</a>
										</div>
									</article>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
					</div>

					<!-- Suggested Day-by-Day Itinerary -->
					<div class="ae-sdest-block">
						<span class="ae-eyebrow"><?php esc_html_e( 'CURATED ITINERARY', 'assam-explorer' ); ?></span>
						<h2 class="ae-sdest-heading"><?php esc_html_e( 'Suggested Day-by-Day Itinerary', 'assam-explorer' ); ?></h2>
						<div class="ae-sdest-itinerary">
							<?php foreach ( $ae_dest['itinerary'] as $ae_it_idx => $ae_step ) :
								$ae_is_open = ( 0 === $ae_it_idx );
								?>
								<div class="ae-itinerary-step <?php echo $ae_is_open ? 'active' : ''; ?>">
									<button type="button" class="ae-itinerary-toggle <?php echo $ae_is_open ? 'active' : ''; ?>" aria-expanded="<?php echo $ae_is_open ? 'true' : 'false'; ?>">
										<span class="ae-itinerary-day"><?php echo esc_html( $ae_step['day'] ); ?></span>
										<span class="ae-itinerary-title"><?php echo esc_html( $ae_step['title'] ); ?></span>
										<span class="ae-itinerary-arrow" aria-hidden="true">+</span>
									</button>
									<div class="ae-itinerary-panel <?php echo $ae_is_open ? 'active' : ''; ?>">
										<?php echo wp_kses_post( wpautop( $ae_step['desc'] ) ); ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- Seasonal Weather & Best Time Guide -->
					<div class="ae-sdest-block">
						<span class="ae-eyebrow"><?php esc_html_e( 'WEATHER & SEASONS', 'assam-explorer' ); ?></span>
						<h2 class="ae-sdest-heading"><?php esc_html_e( 'Seasonal Weather & Best Time Guide', 'assam-explorer' ); ?></h2>
						<div class="ae-sdest-seasons">
							<?php foreach ( $ae_dest['seasons'] as $ae_season ) : ?>
								<div class="ae-season-card">
									<span class="ae-sdest-reach-card__icon" aria-hidden="true">
										<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
									</span>
									<h3><?php echo esc_html( $ae_season['period'] ); ?></h3>
									<p><?php echo esc_html( $ae_season['desc'] ); ?></p>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- How to Reach -->
					<div class="ae-sdest-block">
						<span class="ae-eyebrow"><?php esc_html_e( 'CONNECTIVITY', 'assam-explorer' ); ?></span>
						<h2 class="ae-sdest-heading"><?php echo esc_html( sprintf( __( 'How to Reach %s', 'assam-explorer' ), $ae_dest['short_name'] ) ); ?></h2>
						<div class="ae-sdest-reach">
							<div class="ae-sdest-reach-card">
								<span class="ae-sdest-reach-card__badge"><?php esc_html_e( 'By Air', 'assam-explorer' ); ?></span>
								<h3><?php esc_html_e( 'Nearest Airport', 'assam-explorer' ); ?></h3>
								<p><?php echo esc_html( $ae_dest['reach']['air'] ); ?></p>
							</div>

							<div class="ae-sdest-reach-card">
								<span class="ae-sdest-reach-card__badge"><?php esc_html_e( 'By Train', 'assam-explorer' ); ?></span>
								<h3><?php esc_html_e( 'Rail Connectivity', 'assam-explorer' ); ?></h3>
								<p><?php echo esc_html( $ae_dest['reach']['train'] ); ?></p>
							</div>

							<div class="ae-sdest-reach-card">
								<span class="ae-sdest-reach-card__badge"><?php esc_html_e( 'By Road', 'assam-explorer' ); ?></span>
								<h3><?php esc_html_e( 'Highways & Cabs', 'assam-explorer' ); ?></h3>
								<p><?php echo esc_html( $ae_dest['reach']['road'] ); ?></p>
							</div>
						</div>
					</div>

				</div>

			</div>
		</div>
	</section>

	<!-- 3.4 Full-Width Trip Inquiry Form -->
	<section class="ae-section ae-sdest-inquiry-section" aria-label="<?php esc_attr_e( 'Trip Inquiry', 'assam-explorer' ); ?>">
		<div class="ae-container">
			<div class="ae-section-head ae-text-center" style="text-align: center; max-width: 680px; margin: 0 auto 36px;">
				<span class="ae-eyebrow"><?php esc_html_e( 'CUSTOM ITINERARY', 'assam-explorer' ); ?></span>
				<h2 class="ae-section-title"><?php echo esc_html( sprintf( __( 'Plan Your %s Trip', 'assam-explorer' ), $ae_dest['short_name'] ) ); ?></h2>
				<p class="ae-section-sub"><?php esc_html_e( 'Get a personalized day-by-day plan with verified stays and local cab quotes within 2 hours.', 'assam-explorer' ); ?></p>
			</div>

			<div id="ae-sdest-inquiry" class="ae-sdest-quote-card ae-sdest-quote-card--full">
				<?php
				$ae_cf7_id = 0;
				if ( shortcode_exists( 'contact-form-7' ) ) {
					$ae_cf7_forms = get_posts( array(
						'post_type'      => 'wpcf7_contact_form',
						'post_status'    => 'publish',
						'posts_per_page' => 10,
						'orderby'        => 'date',
						'order'          => 'DESC',
					) );
					if ( ! empty( $ae_cf7_forms ) ) {
						foreach ( $ae_cf7_forms as $ae_cf7_form ) {
							if ( false !== stripos( $ae_cf7_form->post_title, 'destination' ) || false !== stripos( $ae_cf7_form->post_title, 'trip' ) || false !== stripos( $ae_cf7_form->post_title, 'quote' ) ) {
								$ae_cf7_id = (int) $ae_cf7_form->ID;
								break;
							}
						}
						if ( ! $ae_cf7_id ) {
							$ae_cf7_id = (int) $ae_cf7_forms[0]->ID;
						}
					}
				}

				if ( $ae_cf7_id ) :
					echo do_shortcode( '[contact-form-7 id="' . $ae_cf7_id . '"]' );
				else :
				?>
				<form class="ae-sdest-quote-form" id="ae-sdest-quote-form" action="#ae-sdest-inquiry" method="post">
					<input type="hidden" name="destination" value="<?php echo esc_attr( $ae_dest['name'] ); ?>">

					<!-- 1st Row: Arrival Date, Departure Date, No. of People, Kids -->
					<div class="ae-sdest-field-row ae-sdest-field-row--4">
						<div class="ae-sdest-field">
							<label for="ae-quote-arrival"><?php esc_html_e( 'Arrival Date', 'assam-explorer' ); ?></label>
							<input type="date" id="ae-quote-arrival" name="arrival_date" required>
						</div>

						<div class="ae-sdest-field">
							<label for="ae-quote-departure"><?php esc_html_e( 'Departure Date', 'assam-explorer' ); ?></label>
							<input type="date" id="ae-quote-departure" name="departure_date" required>
						</div>

						<div class="ae-sdest-field">
							<label for="ae-quote-people"><?php esc_html_e( 'No. of People', 'assam-explorer' ); ?></label>
							<select id="ae-quote-people" name="people">
								<option value="1">1</option>
								<option value="2" selected>2</option>
								<option value="3">3</option>
								<option value="4">4</option>
								<option value="5">5</option>
								<option value="6+">6+</option>
							</select>
						</div>

						<div class="ae-sdest-field">
							<label for="ae-quote-kids"><?php esc_html_e( 'Kids', 'assam-explorer' ); ?></label>
							<select id="ae-quote-kids" name="kids">
								<option value="0" selected>0</option>
								<option value="1">1</option>
								<option value="2">2</option>
								<option value="3">3</option>
								<option value="4+">4+</option>
							</select>
						</div>
					</div>

					<!-- 2nd Row: Tour Duration, Tour Budget, Regions/Destinations -->
					<div class="ae-sdest-field-row ae-sdest-field-row--3-wide">
						<div class="ae-sdest-field">
							<label for="ae-quote-duration"><?php esc_html_e( 'Tour Duration', 'assam-explorer' ); ?></label>
							<select id="ae-quote-duration" name="duration">
								<option value="1">1</option>
								<option value="2">2</option>
								<option value="3" selected>3</option>
								<option value="4">4</option>
								<option value="5">5</option>
								<option value="6">6</option>
								<option value="7+">7+</option>
							</select>
						</div>

						<div class="ae-sdest-field">
							<label for="ae-quote-budget"><?php esc_html_e( 'Tour Budget', 'assam-explorer' ); ?></label>
							<select id="ae-quote-budget" name="budget">
								<option value="Economic"><?php esc_html_e( 'Economic', 'assam-explorer' ); ?></option>
								<option value="Standard"><?php esc_html_e( 'Standard', 'assam-explorer' ); ?></option>
								<option value="Deluxe"><?php esc_html_e( 'Deluxe', 'assam-explorer' ); ?></option>
								<option value="Luxury"><?php esc_html_e( 'Luxury', 'assam-explorer' ); ?></option>
							</select>
						</div>

						<div class="ae-sdest-field">
							<label for="ae-quote-region"><?php esc_html_e( 'Regions/Destinations', 'assam-explorer' ); ?></label>
							<select id="ae-quote-region" name="region">
								<?php
								$ae_regions = array( 'Assam', 'Arunachal Pradesh', 'Meghalaya', 'Nagaland', 'Manipur', 'Tripura', 'Mizoram', 'Sikkim & North Bengal' );
								foreach ( $ae_regions as $ae_region ) :
									?>
									<option value="<?php echo esc_attr( $ae_region ); ?>"><?php echo esc_html( $ae_region ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>

					<!-- 3rd Row: Your name, Email, Country, Phone No. -->
					<div class="ae-sdest-field-row ae-sdest-field-row--4">
						<div class="ae-sdest-field">
							<label for="ae-quote-name"><?php esc_html_e( 'Your name', 'assam-explorer' ); ?></label>
							<input type="text" id="ae-quote-name" name="name" placeholder="<?php esc_attr_e( 'Your name', 'assam-explorer' ); ?>" required>
						</div>

						<div class="ae-sdest-field">
							<label for="ae-quote-email"><?php esc_html_e( 'Email', 'assam-explorer' ); ?></label>
							<input type="email" id="ae-quote-email" name="email" placeholder="<?php esc_attr_e( 'Email', 'assam-explorer' ); ?>" required>
						</div>

						<div class="ae-sdest-field">
							<label for="ae-quote-country"><?php esc_html_e( 'Country', 'assam-explorer' ); ?></label>
							<select id="ae-quote-country" name="country">
								<option value="India" selected><?php esc_html_e( 'India', 'assam-explorer' ); ?></option>
								<option value="United States"><?php esc_html_e( 'United States', 'assam-explorer' ); ?></option>
								<option value="United Kingdom"><?php esc_html_e( 'United Kingdom', 'assam-explorer' ); ?></option>
								<option value="Australia"><?php esc_html_e( 'Australia', 'assam-explorer' ); ?></option>
								<option value="Canada"><?php esc_html_e( 'Canada', 'assam-explorer' ); ?></option>
								<option value="Other"><?php esc_html_e( 'Other', 'assam-explorer' ); ?></option>
							</select>
						</div>

						<div class="ae-sdest-field">
							<label for="ae-quote-phone"><?php esc_html_e( 'Phone No.', 'assam-explorer' ); ?></label>
							<input type="tel" id="ae-quote-phone" name="phone" placeholder="<?php esc_attr_e( 'Phone No.', 'assam-explorer' ); ?>" required>
						</div>
					</div>

					<!-- 4th Row: Describe Requirements & Travel Plan -->
					<div class="ae-sdest-field">
						<label for="ae-quote-plan"><?php esc_html_e( 'Describe Requirements & Travel Plan', 'assam-explorer' ); ?></label>
						<textarea id="ae-quote-plan" name="requirements" rows="3" placeholder="<?php esc_attr_e( 'Describe Requirements & Travel Plan', 'assam-explorer' ); ?>"></textarea>
					</div>

					<button type="submit" class="ae-btn ae-btn-primary ae-sdest-quote-submit"><?php esc_html_e( 'Get Free Quote →', 'assam-explorer' ); ?></button>
							<p class="ae-sdest-quote-status" id="ae-sdest-quote-status" aria-live="polite" hidden></p>
						</form>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- 3.5 Related Destinations -->
	<section class="ae-section ae-section-light ae-sdest-related" aria-labelledby="ae-related-heading">
		<div class="ae-container">
			<div class="ae-section-head ae-text-center" style="text-align: center; max-width: 680px; margin: 0 auto 40px;">
				<span class="ae-eyebrow"><?php esc_html_e( 'CONTINUE EXPLORING', 'assam-explorer' ); ?></span>
				<h2 id="ae-related-heading" class="ae-section-title"><?php esc_html_e( 'Related Assam Destinations', 'assam-explorer' ); ?></h2>
				<p class="ae-section-sub"><?php esc_html_e( 'Pair this destination with nearby tea estates, river islands, and wildlife reserves across Assam.', 'assam-explorer' ); ?></p>
			</div>

			<?php
			$ae_related_dest_posts = get_posts( array(
				'post_type'      => 'destination',
				'post_status'    => 'publish',
				'posts_per_page' => 3,
				'post__not_in'   => ( isset( $ae_post_id ) && $ae_post_id ) ? array( (int) $ae_post_id ) : array(),
				'orderby'        => 'date',
				'order'          => 'DESC',
			) );
			?>
			<div class="ae-related-grid">
				<?php if ( ! empty( $ae_related_dest_posts ) ) : ?>
					<?php foreach ( $ae_related_dest_posts as $ae_rel_post ) :
						$ae_rel_id       = $ae_rel_post->ID;
						$ae_rel_img      = has_post_thumbnail( $ae_rel_id ) ? get_the_post_thumbnail_url( $ae_rel_id, 'large' ) : $ae_img_uri . 'kamrup.jpg';
						$ae_rel_terms    = get_the_terms( $ae_rel_id, 'destination_category' );
						$ae_rel_cat      = ( ! empty( $ae_rel_terms ) && ! is_wp_error( $ae_rel_terms ) ) ? $ae_rel_terms[0]->name : __( 'Assam Destination', 'assam-explorer' );
						$ae_rel_best     = trim( (string) get_post_meta( $ae_rel_id, '_ae_best_time', true ) );
						$ae_rel_dur      = trim( (string) get_post_meta( $ae_rel_id, '_ae_duration', true ) );
						$ae_rel_budget   = trim( (string) get_post_meta( $ae_rel_id, '_ae_budget', true ) );
						$ae_rel_raw_desc = has_excerpt( $ae_rel_id ) ? get_the_excerpt( $ae_rel_id ) : wp_strip_all_tags( $ae_rel_post->post_content );
						$ae_rel_desc     = $ae_rel_raw_desc ? wp_trim_words( $ae_rel_raw_desc, 16, '...' ) : __( 'Explore curated itineraries, landmarks, and travel tips for this Assam destination.', 'assam-explorer' );
						?>
						<article class="ae-related-card">
							<div class="ae-related-card__media">
								<a href="<?php echo esc_url( get_permalink( $ae_rel_id ) ); ?>">
									<img src="<?php echo esc_url( $ae_rel_img ); ?>" alt="<?php echo esc_attr( $ae_rel_post->post_title ); ?>" loading="lazy">
								</a>
								<span class="ae-related-card__badge"><?php echo esc_html( $ae_rel_cat ); ?></span>
								<span class="ae-related-card__season"><?php echo esc_html( '' !== $ae_rel_best ? $ae_rel_best : 'Oct – Apr' ); ?></span>
							</div>
							<div class="ae-related-card__body">
								<h3><a href="<?php echo esc_url( get_permalink( $ae_rel_id ) ); ?>" style="color:inherit;text-decoration:none;"><?php echo esc_html( $ae_rel_post->post_title ); ?></a></h3>
								<p><?php echo esc_html( $ae_rel_desc ); ?></p>
								<div class="ae-spot-meta">
									<span>
										<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
										<?php echo esc_html( '' !== $ae_rel_dur ? $ae_rel_dur : '2–3 Days' ); ?>
									</span>
									<span>
										<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 3h12"/><path d="M6 8h12"/><path d="M6 13l8.5 8"/><path d="M6 13h3a4 4 0 0 0 0-8"/></svg>
										<?php echo esc_html( '' !== $ae_rel_budget ? $ae_rel_budget : '₹8,000+' ); ?>
									</span>
								</div>
								<a href="<?php echo esc_url( get_permalink( $ae_rel_id ) ); ?>" class="ae-spot-cta"><?php esc_html_e( 'Explore Guide', 'assam-explorer' ); ?> &rarr;</a>
							</div>
						</article>
					<?php endforeach; ?>
				<?php else : ?>
					<?php foreach ( $ae_related_destinations as $ae_rel_slug => $ae_rel ) : ?>
						<article class="ae-related-card">
							<div class="ae-related-card__media">
								<img src="<?php echo esc_url( $ae_img_uri . $ae_rel['hero_image'] ); ?>" alt="<?php echo esc_attr( $ae_rel['name'] ); ?>" loading="lazy">
								<span class="ae-related-card__badge"><?php echo esc_html( $ae_rel['category'] ); ?></span>
								<span class="ae-related-card__season"><?php echo esc_html( $ae_rel['best_time'] ); ?></span>
							</div>
							<div class="ae-related-card__body">
								<h3><?php echo esc_html( $ae_rel['name'] ); ?></h3>
								<p><?php echo esc_html( $ae_rel['subtitle'] ); ?></p>
								<div class="ae-spot-meta">
									<span>
										<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
										<?php echo esc_html( $ae_rel['duration'] ); ?>
									</span>
									<span>
										<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 3h12"/><path d="M6 8h12"/><path d="M6 13l8.5 8"/><path d="M6 13h3a4 4 0 0 0 0-8"/></svg>
										<?php echo esc_html( $ae_rel['budget'] ); ?>
									</span>
								</div>
								<a href="<?php echo esc_url( assam_explorer_get_single_destination_url( $ae_rel_slug ) ); ?>" class="ae-spot-cta"><?php esc_html_e( 'Explore Guide', 'assam-explorer' ); ?> &rarr;</a>
							</div>
						</article>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- 4. Full-Width Sticky CTA Banner (Same as Homepage & About Us) -->
	<section class="ae-cta-banner ae-cta-full" aria-labelledby="ae-cta-heading" style="background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.88) 0%, rgba(30, 41, 59, 0.78) 100%), url('<?php echo esc_url( $ae_img_uri . 'jorhat.jpg' ); ?>'); background-size: cover; background-position: center; background-attachment: fixed;">
		<div class="ae-container ae-cta-inner">
			<div class="ae-cta-text">
				<span class="ae-hero-badge" style="margin-bottom: 14px;">Tailored Assam Experiences</span>
				<h2 id="ae-cta-heading" class="ae-cta-title">Start Planning Your Assam<br>Trip Today</h2>
				<p class="ae-cta-subtitle">Get a custom itinerary tailored to your travel dates, budget, and interests from our local Assam experts.</p>
			</div>
			<div class="ae-cta-actions">
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="ae-btn ae-btn-primary">Plan Your Trip &rarr;</a>
				<a href="<?php echo esc_url( home_url( '/tour-packages/' ) ); ?>" class="ae-btn ae-btn-outline">Browse Packages</a>
			</div>
		</div>
	</section>

	<!-- 5. 2-Column FAQ Accordion (Same as Homepage & About Us) -->
	<section class="ae-section ae-section-light ae-faq" aria-labelledby="ae-faq-heading">
		<div class="ae-container">
			<div class="ae-section-head ae-text-center" style="text-align: center; max-width: 680px; margin: 0 auto 40px;">
				<span class="ae-eyebrow">TRAVEL HELP</span>
				<h2 id="ae-faq-heading" class="ae-section-title">Frequently Asked Questions</h2>
				<p class="ae-section-sub">Quick answers to common questions about Assam Explorer, custom packages, permits, and verified stays.</p>
			</div>

			<div class="ae-faq-grid">
				<div class="ae-faq-list">
					<?php
					$ae_faq_items = ! empty( $ae_custom_faqs ) ? $ae_custom_faqs : array(
						array(
							'q' => 'What is Assam Explorer?',
							'a' => 'Assam Explorer is a Guwahati-based travel platform and tour specialist dedicated to helping travelers discover destinations, attractions, verified hotels, and custom tour packages across Assam and North East India.',
						),
						array(
							'q' => 'Do you offer customized Assam & Northeast tour packages?',
							'a' => 'Yes, we craft flexible and affordable itineraries covering Kaziranga, Majuli, Guwahati, Meghalaya, and Arunachal Pradesh for families, couples, and groups.',
						),
						array(
							'q' => 'Can I book verified hotels and cabs through Assam Explorer?',
							'a' => 'Yes, you can book verified hotels, eco-resorts, tea bungalows, and experienced local drivers with transparent pricing and 24/7 support.',
						),
						array(
							'q' => 'Do you assist with Inner Line Permits (ILP) and safari bookings?',
							'a' => 'Yes, our local team handles Kaziranga jeep/elephant safari bookings as well as Inner Line Permits (ILP) required for Arunachal Pradesh, Nagaland, and Mizoram.',
						),
					);
					foreach ( $ae_faq_items as $ae_f_idx => $ae_f_item ) :
						$ae_f_open = ( 0 === $ae_f_idx );
						?>
						<div class="ae-faq-item <?php echo $ae_f_open ? 'active' : ''; ?>">
							<button type="button" class="ae-faq-question <?php echo $ae_f_open ? 'active' : ''; ?>" aria-expanded="<?php echo $ae_f_open ? 'true' : 'false'; ?>">
								<span><?php echo esc_html( $ae_f_item['q'] ); ?></span>
								<span class="ae-faq-icon" aria-hidden="true">+</span>
							</button>
							<div class="ae-faq-answer <?php echo $ae_f_open ? 'active' : ''; ?>">
								<?php echo wp_kses_post( wpautop( $ae_f_item['a'] ) ); ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<?php
				$ae_faq_schema_entities = array();
				foreach ( $ae_faq_items as $ae_s_item ) {
					if ( '' === trim( $ae_s_item['q'] ) || '' === trim( $ae_s_item['a'] ) ) {
						continue;
					}
					$ae_faq_schema_entities[] = array(
						'@type'          => 'Question',
						'name'           => wp_strip_all_tags( $ae_s_item['q'] ),
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => wp_strip_all_tags( $ae_s_item['a'] ),
						),
					);
				}
				if ( ! empty( $ae_faq_schema_entities ) ) :
					?>
					<script type="application/ld+json"><?php echo wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $ae_faq_schema_entities ) ); ?></script>
				<?php endif; ?>

				<div class="ae-faq-media">
					<img src="<?php echo esc_url( $ae_img_uri . 'about.jpg' ); ?>" alt="Scenic Assam travel landscape" loading="lazy">
				</div>
			</div>
		</div>
	</section>

</main>

<!-- Gallery Lightbox Modal -->
<div id="ae-lightbox" class="ae-lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Photo Lightbox', 'assam-explorer' ); ?>" hidden>
	<button type="button" class="ae-lightbox__close" aria-label="<?php esc_attr_e( 'Close lightbox', 'assam-explorer' ); ?>">&times;</button>
	<button type="button" class="ae-lightbox__nav ae-lightbox__prev" aria-label="<?php esc_attr_e( 'Previous photo', 'assam-explorer' ); ?>">&larr;</button>
	<figure class="ae-lightbox__figure">
		<img src="" alt="" class="ae-lightbox__img">
		<figcaption class="ae-lightbox__caption"></figcaption>
	</figure>
	<button type="button" class="ae-lightbox__nav ae-lightbox__next" aria-label="<?php esc_attr_e( 'Next photo', 'assam-explorer' ); ?>">&rarr;</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
	var quoteForm = document.getElementById('ae-sdest-quote-form');
	var quoteStatus = document.getElementById('ae-sdest-quote-status');
	if (quoteForm && quoteStatus) {
		quoteForm.addEventListener('submit', function (e) {
			e.preventDefault();
			var nameField = quoteForm.querySelector('#ae-quote-name');
			var nameVal = nameField ? nameField.value.trim() : '';
			quoteStatus.textContent = (nameVal ? 'Thank you, ' + nameVal + '! ' : 'Thank you! ') + 'Our Guwahati desk has received your inquiry and will reach out shortly.';
			quoteStatus.hidden = false;
			quoteForm.reset();
		});
	}
});
</script>

<?php
get_footer();
