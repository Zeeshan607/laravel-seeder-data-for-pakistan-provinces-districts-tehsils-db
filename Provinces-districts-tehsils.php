<?php
/*  provinces data */
$data = [
    array('id' => 1, 'name' => 'Islamabad'),
    array('id' => 2, 'name' => 'Punjab'),
    array('id' => 3, 'name' => 'Balochistan'),
    array('id' => 4, 'name' => 'Khyber Pakhtunkhwa'),
    array('id' => 5, 'name' => 'Sindh'),
    array('id' => 6, 'name' => 'Azad Jammu and Kashmir'),
    array('id' => 7, 'name' => 'Gilgit-Baltistan'),
];
foreach ($data as $value) {
    Province::create($value);
}

/*  districts data */
$data = [
    array('id' => 1,'name' => 'Islamabad','province_id' => '1'
    ),
    array('id' => 2,'name' => 'Bahawalnagar','province_id' => '2'
    ),
    array('id' => 3,'name' => 'Bahawalpur','province_id' => '2'
    ),
    array('id' => 4,'name' => 'Rahim Yar Khan','province_id' => '2'
    ),
    array('id' => 5,'name' => 'Dera Ghazi Khan','province_id' => '2'
    ),
    array('id' => 6,'name' => 'Layyah','province_id' => '2'
    ),
    array('id' => 7,'name' => 'Muzaffargarh','province_id' => '2'
    ),
    array('id' => 8,'name' => 'Rajanpur','province_id' => '2'
    ),
    array('id' => 9,'name' => 'Chiniot','province_id' => '2'
    ),
    array('id' => 10,'name' => 'Faisalabad ','province_id' => '2'
    ),
    array('id' => 11,'name' => 'Jhang','province_id' => '2'
    ),
    array('id' => 12,'name' => 'Toba Tek Singh ','province_id' => '2'
    ),
    array('id' => 13,'name' => 'Gujranwala ','province_id' => '2'
    ),
    array('id' => 14,'name' => 'Gujrat ','province_id' => '2'
    ),
    array('id' => 15,'name' => 'Hafizabad','province_id' => '2'
    ),
    array('id' => 16,'name' => 'Mandi Bahauddin','province_id' => '2'
    ),
    array('id' => 17,'name' => 'Narowal','province_id' => '2'
    ),
    array('id' => 18,'name' => 'Sialkot','province_id' => '2'
    ),
    array('id' => 19,'name' => 'Kasur','province_id' => '2'
    ),
    array('id' => 20,'name' => 'Lahore','province_id' => '2'
    ),
    array('id' => 21,'name' => 'Nankana Sahib','province_id' => '2'
    ),
    array('id' => 22,'name' => 'Sheikhupura','province_id' => '2'
    ),
    array('id' => 23,'name' => 'Khanewal','province_id' => '2'
    ),
    array('id' => 24,'name' => 'Lodhran','province_id' => '2'
    ),
    array('id' => 25,'name' => 'Multan','province_id' => '2'
    ),
    array('id' => 26,'name' => 'Vehari','province_id' => '2'
    ),
    array('id' => 27,'name' => 'Attock','province_id' => '2'
    ),
    array('id' => 28,'name' => 'Chakwal','province_id' => '2'
    ),
    array('id' => 29,'name' => 'Jhelum','province_id' => '2'
    ),
    array('id' => 30,'name' => 'Rawalpindi','province_id' => '2'
    ),
    array('id' => 31,'name' => 'Okara','province_id' => '2'
    ),
    array('id' => 32,'name' => 'Pakpattan','province_id' => '2'
    ),
    array('id' => 33,'name' => 'Sahiwal','province_id' => '2'
    ),
    array('id' => 34,'name' => 'Bhakkar','province_id' => '2'
    ),
    array('id' => 35,'name' => 'Khushab','province_id' => '2'
    ),
    array('id' => 36,'name' => 'Mianwali','province_id' => '2'
    ),
    array('id' => 37,'name' => 'Sargodha','province_id' => '2'
    ),
    array('id' => 38,'name' => 'Quetta','province_id' => '3'
    ),
    array('id' => 39,'name' => 'Pishin','province_id' => '3'
    ),
    array('id' => 40,'name' => 'Killa Abdullah','province_id' => '3'
    ),
    array('id' => 41,'name' => 'Chagai ','province_id' => '3'
    ),
    array('id' => 42,'name' => 'Nushki','province_id' => '3'
    ),
    array('id' => 43,'name' => 'Zhob','province_id' => '3'
    ),
    array('id' => 44,'name' => 'Barkhan','province_id' => '3'
    ),
    array('id' => 45,'name' => 'Musakhel','province_id' => '3'
    ),
    array('id' => 46,'name' => 'Killa Saifullah','province_id' => '3'
    ),
    array('id' => 47,'name' => 'Loralai','province_id' => '3'
    ),
    array('id' => 48,'name' => 'Sheerani','province_id' => '3'
    ),
    array('id' => 49,'name' => 'Sibi','province_id' => '3'
    ),
    array('id' => 50,'name' => 'Lehri','province_id' => '3'
    ),
    array('id' => 51,'name' => 'Harnai','province_id' => '3'
    ),
    array('id' => 52,'name' => 'Ziarat','province_id' => '3'
    ),
    array('id' => 53,'name' => 'Kohlu','province_id' => '3'
    ),
    array('id' => 54,'name' => 'Dera Bugti','province_id' => '3'
    ),
    array('id' => 55,'name' => 'Nasirabad ','province_id' => '3'
    ),
    array('id' => 56,'name' => 'Jaffarabad','province_id' => '3'
    ),
    array('id' => 57,'name' => 'Kachhi (Bolan)','province_id' => '3'
    ),
    array('id' => 58,'name' => 'Jhal Magsi ','province_id' => '3'
    ),
    array('id' => 59,'name' => 'Sohbatpur','province_id' => '3'
    ),
    array('id' => 60,'name' => 'Kalat','province_id' => '3'
    ),
    array('id' => 61,'name' => 'Mastung','province_id' => '3'
    ),
    array('id' => 62,'name' => 'Khuzdar','province_id' => '3'
    ),
    array('id' => 63,'name' => 'Awaran','province_id' => '3'
    ),
    array('id' => 64,'name' => 'Kharan','province_id' => '3'
    ),
    array('id' => 65,'name' => 'Washuk','province_id' => '3'
    ),
    array('id' => 66,'name' => 'Lasbela','province_id' => '3'
    ),
    array('id' => 67,'name' => 'Kech (At Turbat)','province_id' => '3'
    ),
    array('id' => 68,'name' => 'Gwadar','province_id' => '3'
    ),
    array('id' => 69,'name' => 'Panjgur','province_id' => '3'
    ),
    array('id' => 70,'name' => 'Chitral','province_id' => '4'
    ),
    array('id' => 71,'name' => 'Upper Dir (At Dir)','province_id' => '4'
    ),
    array('id' => 72,'name' => 'Lower Dir ','province_id' => '4'
    ),
    array('id' => 73,'name' => 'Swat (At Mingora)','province_id' => '4'
    ),
    array('id' => 74,'name' => 'Shangla (At Alpuri)','province_id' => '4'
    ),
    array('id' => 75,'name' => 'Buner','province_id' => '4'
    ),
    array('id' => 76,'name' => 'Malakand','province_id' => '4'
    ),
    array('id' => 77,'name' => 'Kohistan','province_id' => '4'
    ),
    array('id' => 78,'name' => 'Mansehra','province_id' => '4'
    ),
    array('id' => 79,'name' => 'Torghar (At Oghi)','province_id' => '4'
    ),
    array('id' => 80,'name' => 'Batagram (At Bana)','province_id' => '4'
    ),
    array('id' => 81,'name' => 'Abbottabad','province_id' => '4'
    ),
    array('id' => 82,'name' => 'Haripur','province_id' => '4'
    ),
    array('id' => 83,'name' => 'Mardan','province_id' => '4'
    ),
    array('id' => 84,'name' => 'Swabi','province_id' => '4'
    ),
    array('id' => 85,'name' => 'Charsadda','province_id' => '4'
    ),
    array('id' => 86,'name' => 'Peshawar','province_id' => '4'
    ),
    array('id' => 87,'name' => 'Nowshera','province_id' => '4'
    ),
    array('id' => 88,'name' => 'Kohat','province_id' => '4'
    ),
    array('id' => 89,'name' => 'Hangu','province_id' => '4'
    ),
    array('id' => 90,'name' => 'Karak','province_id' => '4'
    ),
    array('id' => 91,'name' => 'Bannu','province_id' => '4'
    ),
    array('id' => 92,'name' => 'Lakki Marwat','province_id' => '4'
    ),
    array('id' => 93,'name' => 'Dera Ismail Khan','province_id' => '4'
    ),
    array('id' => 94,'name' => 'Tank','province_id' => '4'
    ),
    array('id' => 95,'name' => 'Larkana','province_id' => '5'
    ),
    array('id' => 96,'name' => 'Kashmore','province_id' => '5'
    ),
    array('id' => 97,'name' => 'Shikarpur','province_id' => '5'
    ),
    array('id' => 98,'name' => 'Jacobabad','province_id' => '5'
    ),
    array('id' => 99,'name' => 'Kambar Shahdadkot','province_id' => '5'
    ),
    array('id' => 100,'name' => 'Sukkur','province_id' => '5'
    ),
    array('id' => 101,'name' => 'Ghotki (At Mirpur Mathelo)','province_id' => '5'
    ),
    array('id' => 102,'name' => 'Khairpur','province_id' => '5'
    ),
    array('id' => 103,'name' => 'Shaheed Benazirabad','province_id' => '5'
    ),
    array('id' => 104,'name' => 'Naushahro Feroze','province_id' => '5'
    ),
    array('id' => 105,'name' => 'Sanghar','province_id' => '5'
    ),
    array('id' => 106,'name' => 'Hyderabad','province_id' => '5'
    ),
    array('id' => 107,'name' => 'Jamshoro','province_id' => '5'
    ),
    array('id' => 108,'name' => 'Dadu','province_id' => '5'
    ),
    array('id' => 109,'name' => 'Matiari','province_id' => '5'
    ),
    array('id' => 110,'name' => 'Tando Allahyar','province_id' => '5'
    ),
    array('id' => 111,'name' => 'Tando Muhammad Khan','province_id' => '5'
    ),
    array('id' => 112,'name' => 'Badin','province_id' => '5'
    ),
    array('id' => 113,'name' => 'Thatta','province_id' => '5'
    ),
    array('id' => 114,'name' => 'Sujawal','province_id' => '5'
    ),
    array('id' => 115,'name' => 'Mirpur Khas','province_id' => '5'
    ),
    array('id' => 116,'name' => 'Tharparkar','province_id' => '5'
    ),
    array('id' => 117,'name' => 'Umerkot','province_id' => '5'
    ),
    array('id' => 118,'name' => 'Karachi East','province_id' => '5'
    ),
    array('id' => 119,'name' => 'Karachi West','province_id' => '5'
    ),
    array('id' => 120,'name' => 'Karachi South','province_id' => '5'
    ),
    array('id' => 121,'name' => 'Karachi Central','province_id' => '5'
    ),
    array('id' => 122,'name' => 'Malir','province_id' => '5'
    ),
    array('id' => 123,'name' => 'Korangi','province_id' => '5'
    ),
    array('id' => 124,'name' => 'Khaar','province_id' => '4'
    ),
    array('id' => 125,'name' => 'Nawagai','province_id' => '4'
    ),
    array('id' => 126,'name' => 'Lower Mohmand','province_id' => '4'
    ),
    array('id' => 127,'name' => 'Upper Mohmand','province_id' => '4'
    ),
    array('id' => 128,'name' => 'Jamrud','province_id' => '4'
    ),
    array('id' => 129,'name' => 'Landi Kotal','province_id' => '4'
    ),
    array('id' => 130,'name' => 'Bara','province_id' => '4'
    ),
    array('id' => 131,'name' => 'Lower Orakzai','province_id' => '4'
    ),
    array('id' => 132,'name' => 'Upper Orakzai','province_id' => '4'
    ),
    array('id' => 133,'name' => 'Lower Kurram','province_id' => '4'
    ),
    array('id' => 134,'name' => 'Central Kurram','province_id' => '4'
    ),
    array('id' => 135,'name' => 'Upper Kurram','province_id' => '4'
    ),
    array('id' => 136,'name' => 'Mirali','province_id' => '4'
    ),
    array('id' => 137,'name' => 'Miramshah','province_id' => '4'
    ),
    array('id' => 138,'name' => 'Razmak','province_id' => '4'
    ),
    array('id' => 139,'name' => 'Ladha','province_id' => '4'
    ),
    array('id' => 140,'name' => 'Sarwakai','province_id' => '4'
    ),
    array('id' => 141,'name' => 'Wanna','province_id' => '4'
    ),
    array('id' => 142,'name' => 'Muzaffarabad','province_id' => '6'
    ),
    array('id' => 143,'name' => 'Hattian Bala','province_id' => '6'
    ),
    array('id' => 144,'name' => 'Neelum','province_id' => '6'
    ),
    array('id' => 145,'name' => 'Bagh','province_id' => '6'
    ),
    array('id' => 146,'name' => 'Haveli','province_id' => '6'
    ),
    array('id' => 147,'name' => 'Sudhnoti','province_id' => '6'
    ),
    array('id' => 148,'name' => 'Poonch','province_id' => '6'
    ),
    array('id' => 149,'name' => 'Mirpur','province_id' => '6'
    ),
    array('id' => 150,'name' => 'Kotli','province_id' => '6'
    ),
    array('id' => 151,'name' => 'Bhimber','province_id' => '6'
    ),
    array('id' => 152,'name' => 'Gilgit','province_id' => '7'
    ),
    array('id' => 153,'name' => 'Ghizer (At Gakuch)','province_id' => '7'
    ),
    array('id' => 154,'name' => 'Hunza','province_id' => '7'
    ),
    array('id' => 155,'name' => 'Nagar','province_id' => '7'
    ),
    array('id' => 156,'name' => 'Baltistan (At Skardu)','province_id' => '7'
    ),
    array('id' => 157,'name' => 'Kharmang','province_id' => '7'
    ),
    array('id' => 158,'name' => 'Shigar','province_id' => '7'
    ),
    array('id' => 159,'name' => 'Ghanche (At Khaplu)','province_id' => '7'
    ),
    array('id' => 160,'name' => 'Diamir','province_id' => '7'
    ),
    array('id' => 161,'name' => 'Astore','province_id' => '7'
    ),


];
foreach ($data as $value) {
    District::create($value);
}

/* tehsils data */
$data = [
    array('id' => 1,'name' => 'Islamabad','district_id' => '1'
    ),
    array('id' => 2,'name' => 'Bahawalnagar','district_id' => '2'
    ),
    array('id' => 3,'name' => 'Chishtian','district_id' => '2'
    ),
    array('id' => 4,'name' => 'Fort Abbas','district_id' => '2'
    ),
    array('id' => 5,'name' => 'Haroonabad','district_id' => '2'
    ),
    array('id' => 6,'name' => 'Minchinabad','district_id' => '2'
    ),
    array('id' => 7,'name' => 'Ahmadpur East','district_id' => '3'
    ),
    array('id' => 8,'name' => 'Bahawalpur City','district_id' => '3'
    ),
    array('id' => 9,'name' => 'Bahawalpur Saddar','district_id' => '3'
    ),
    array('id' => 10,'name' => 'Hasilpur','district_id' => '3'
    ),
    array('id' => 11,'name' => 'Khairpur Tamewali','district_id' => '3'
    ),
    array('id' => 12,'name' => 'Yazman','district_id' => '3'
    ),
    array('id' => 13,'name' => 'Khanpur','district_id' => '4'
    ),
    array('id' => 14,'name' => 'Liaquatpur','district_id' => '4'
    ),
    array('id' => 15,'name' => 'Rahim Yar Khan','district_id' => '4'
    ),
    array('id' => 16,'name' => 'Sadiqabad','district_id' => '4'
    ),
    array('id' => 17,'name' => 'De-Excluded Area D.G. Khan','district_id' => '5'
    ),
    array('id' => 18,'name' => 'Dera Ghazi Khan','district_id' => '5'
    ),
    array('id' => 19,'name' => 'Kot Chatta','district_id' => '5'
    ),
    array('id' => 20,'name' => 'Koh-e-Suleman','district_id' => '5'
    ),
    array('id' => 21,'name' => 'Taunsa','district_id' => '5'
    ),
    array('id' => 22,'name' => 'Chaubara','district_id' => '6'
    ),
    array('id' => 23,'name' => 'Karor Lal Esan','district_id' => '6'
    ),
    array('id' => 24,'name' => 'Layyah','district_id' => '6'
    ),
    array('id' => 25,'name' => 'Alipur','district_id' => '7'
    ),
    array('id' => 26,'name' => 'Jatoi','district_id' => '7'
    ),
    array('id' => 27,'name' => 'Kot Addu','district_id' => '7'
    ),
    array('id' => 28,'name' => 'Muzaffargarh','district_id' => '7'
    ),
    array('id' => 29,'name' => 'De-Excluded Area Rajanpur','district_id' => '8'
    ),
    array('id' => 30,'name' => 'Jampur','district_id' => '8'
    ),
    array('id' => 31,'name' => 'Rajanpur','district_id' => '8'
    ),
    array('id' => 32,'name' => 'Rojhan','district_id' => '8'
    ),
    array('id' => 33,'name' => 'Bhawana','district_id' => '9'
    ),
    array('id' => 34,'name' => 'Chiniot','district_id' => '9'
    ),
    array('id' => 35,'name' => 'Lalian','district_id' => '9'
    ),
    array('id' => 36,'name' => 'Chak Jhumra','district_id' => '10'
    ),
    array('id' => 37,'name' => 'Faisalabad City','district_id' => '10'
    ),
    array('id' => 38,'name' => 'Faisalabad Sadar','district_id' => '10'
    ),
    array('id' => 39,'name' => 'Jaranwala','district_id' => '10'
    ),
    array('id' => 40,'name' => 'Sammundri','district_id' => '10'
    ),
    array('id' => 41,'name' => 'Tandlian Wala','district_id' => '10'
    ),
    array('id' => 42,'name' => '18-Hazari','district_id' => '11'
    ),
    array('id' => 43,'name' => 'Ahmadpur Sial','district_id' => '11'
    ),
    array('id' => 44,'name' => 'Jhang','district_id' => '11'
    ),
    array('id' => 45,'name' => 'Shorkot','district_id' => '11'
    ),
    array('id' => 46,'name' => 'Gojra','district_id' => '12'
    ),
    array('id' => 47,'name' => 'Kamalia','district_id' => '12'
    ),
    array('id' => 48,'name' => 'Pirmahal','district_id' => '12'
    ),
    array('id' => 49,'name' => 'Toba Tek Singh','district_id' => '12'
    ),
    array('id' => 50,'name' => 'Gujranwala City','district_id' => '13'
    ),
    array('id' => 51,'name' => 'Gujranwala Saddar','district_id' => '13'
    ),
    array('id' => 52,'name' => 'Kamoke','district_id' => '13'
    ),
    array('id' => 53,'name' => 'Nowshera Virkan','district_id' => '13'
    ),
    array('id' => 54,'name' => 'Wazirabad','district_id' => '13'
    ),
    array('id' => 55,'name' => 'Gujrat','district_id' => '14'
    ),
    array('id' => 56,'name' => 'Kharian','district_id' => '14'
    ),
    array('id' => 57,'name' => 'Sarai Alamgir','district_id' => '14'
    ),
    array('id' => 58,'name' => 'Jalalpure Jattan','district_id' => '14'
    ),
    array('id' => 59,'name' => 'Hafizabad','district_id' => '15'
    ),
    array('id' => 60,'name' => 'Pindi Bhattian','district_id' => '15'
    ),
    array('id' => 61,'name' => 'Malakwal','district_id' => '16'
    ),
    array('id' => 62,'name' => 'Mandi Bahauddin','district_id' => '16'
    ),
    array('id' => 63,'name' => 'Phalia','district_id' => '16'
    ),
    array('id' => 64,'name' => 'Narowal','district_id' => '17'
    ),
    array('id' => 65,'name' => 'Shakargarh','district_id' => '17'
    ),
    array('id' => 66,'name' => 'Zafarwal','district_id' => '17'
    ),
    array('id' => 67,'name' => 'Daska','district_id' => '18'
    ),
    array('id' => 68,'name' => 'Pasrur','district_id' => '18'
    ),
    array('id' => 69,'name' => 'Sambrial','district_id' => '18'
    ),
    array('id' => 70,'name' => 'Sialkot','district_id' => '18'
    ),
    array('id' => 71,'name' => 'Chunian','district_id' => '19'
    ),
    array('id' => 72,'name' => 'Kasur','district_id' => '19'
    ),
    array('id' => 73,'name' => 'Kot Radha Kishan','district_id' => '19'
    ),
    array('id' => 74,'name' => 'Pattoki','district_id' => '19'
    ),
    array('id' => 75,'name' => 'Lahore Cantt','district_id' => '20'
    ),
    array('id' => 76,'name' => 'Lahore City','district_id' => '20'
    ),
    array('id' => 77,'name' => 'Model Town','district_id' => '20'
    ),
    array('id' => 78,'name' => 'Raiwind','district_id' => '20'
    ),
    array('id' => 79,'name' => 'Shalimar','district_id' => '20'
    ),
    array('id' => 80,'name' => 'Nankana Sahib','district_id' => '21'
    ),
    array('id' => 81,'name' => 'Sangla Hill','district_id' => '21'
    ),
    array('id' => 82,'name' => 'Shah Kot','district_id' => '21'
    ),
    array('id' => 83,'name' => 'Firozewala','district_id' => '22'
    ),
    array('id' => 84,'name' => 'Muridke','district_id' => '22'
    ),
    array('id' => 85,'name' => 'Safdarabad','district_id' => '22'
    ),
    array('id' => 86,'name' => 'Sharak Pur','district_id' => '22'
    ),
    array('id' => 87,'name' => 'Sheikhupura','district_id' => '22'
    ),
    array('id' => 88,'name' => 'Jahanian','district_id' => '23'
    ),
    array('id' => 89,'name' => 'Kabirwala','district_id' => '23'
    ),
    array('id' => 90,'name' => 'Khanewal','district_id' => '23'
    ),
    array('id' => 91,'name' => 'Mian Channu','district_id' => '23'
    ),
    array('id' => 92,'name' => 'Dunyapur','district_id' => '24'
    ),
    array('id' => 93,'name' => 'Kahror Pacca','district_id' => '24'
    ),
    array('id' => 94,'name' => 'Lodhran','district_id' => '24'
    ),
    array('id' => 95,'name' => 'Jalalpur Pirwala','district_id' => '25'
    ),
    array('id' => 96,'name' => 'Multan City','district_id' => '25'
    ),
    array('id' => 97,'name' => 'Multan Saddar','district_id' => '25'
    ),
    array('id' => 98,'name' => 'Shujabad','district_id' => '25'
    ),
    array('id' => 99,'name' => 'Burewala','district_id' => '26'
    ),
    array('id' => 100,'name' => 'Mailsi','district_id' => '26'
    ),
    array('id' => 101,'name' => 'Vehari','district_id' => '26'
    ),
    array('id' => 102,'name' => 'Attock','district_id' => '27'
    ),
    array('id' => 103,'name' => 'Fateh Jang','district_id' => '27'
    ),
    array('id' => 104,'name' => 'HasanAbdal','district_id' => '27'
    ),
    array('id' => 105,'name' => 'Hazro','district_id' => '27'
    ),
    array('id' => 106,'name' => 'Jand','district_id' => '27'
    ),
    array('id' => 107,'name' => 'Pindi Gheb','district_id' => '27'
    ),
    array('id' => 108,'name' => 'Chakwal','district_id' => '28'
    ),
    array('id' => 109,'name' => 'Choa Saidan Shah','district_id' => '28'
    ),
    array('id' => 110,'name' => 'Kallar Kahar','district_id' => '28'
    ),
    array('id' => 111,'name' => 'Lawa','district_id' => '28'
    ),
    array('id' => 112,'name' => 'Talagang','district_id' => '28'
    ),
    array('id' => 113,'name' => 'Dina','district_id' => '29'
    ),
    array('id' => 114,'name' => 'Jhelum','district_id' => '29'
    ),
    array('id' => 115,'name' => 'Pind Dadan Khan','district_id' => '29'
    ),
    array('id' => 116,'name' => 'Sohawa','district_id' => '29'
    ),
    array('id' => 117,'name' => 'Rawalpindi','district_id' => '30'
    ),
    array('id' => 118,'name' => 'Gujar Khan','district_id' => '30'
    ),
    array('id' => 119,'name' => 'Kahuta','district_id' => '30'
    ),
    array('id' => 120,'name' => 'Kallar Syedan','district_id' => '30'
    ),
    array('id' => 121,'name' => 'Kotli Sattian','district_id' => '30'
    ),
    array('id' => 122,'name' => 'Murree','district_id' => '30'
    ),
    array('id' => 123,'name' => 'Taxila','district_id' => '30'
    ),
    array('id' => 124,'name' => 'Depalpur','district_id' => '31'
    ),
    array('id' => 125,'name' => 'Okara','district_id' => '31'
    ),
    array('id' => 126,'name' => 'Renala Khurd','district_id' => '31'
    ),
    array('id' => 127,'name' => 'Arifwala','district_id' => '32'
    ),
    array('id' => 128,'name' => 'Pakpattan','district_id' => '32'
    ),
    array('id' => 129,'name' => 'Chichawatni','district_id' => '33'
    ),
    array('id' => 130,'name' => 'Sahiwal','district_id' => '33'
    ),
    array('id' => 131,'name' => 'Noor Shah','district_id' => '33'
    ),
    array('id' => 132,'name' => 'Bhakkar','district_id' => '34'
    ),
    array('id' => 133,'name' => 'Darya Khan','district_id' => '34'
    ),
    array('id' => 134,'name' => 'Kalur Kot','district_id' => '34'
    ),
    array('id' => 135,'name' => 'Mankera','district_id' => '34'
    ),
    array('id' => 136,'name' => 'Khushab','district_id' => '35'
    ),
    array('id' => 137,'name' => 'Nurpur Thal','district_id' => '35'
    ),
    array('id' => 138,'name' => 'Quaidabad','district_id' => '35'
    ),
    array('id' => 139,'name' => 'Naushera','district_id' => '35'
    ),
    array('id' => 140,'name' => 'Isa Khel','district_id' => '36'
    ),
    array('id' => 141,'name' => 'Mianwali','district_id' => '36'
    ),
    array('id' => 142,'name' => 'Piplan','district_id' => '36'
    ),
    array('id' => 143,'name' => 'Bhalwal','district_id' => '37'
    ),
    array('id' => 144,'name' => 'Bhera','district_id' => '37'
    ),
    array('id' => 145,'name' => 'Kot Momin','district_id' => '37'
    ),
    array('id' => 146,'name' => 'Sahiwal','district_id' => '37'
    ),
    array('id' => 147,'name' => 'Sargodha','district_id' => '37'
    ),
    array('id' => 148,'name' => 'Shahpur','district_id' => '37'
    ),
    array('id' => 149,'name' => 'Sillanwali','district_id' => '37'
    ),
    array('id' => 150,'name' => 'Panjpai','district_id' => '38'
    ),
    array('id' => 151,'name' => 'Quetta City','district_id' => '38'
    ),
    array('id' => 152,'name' => 'Quetta Saddar','district_id' => '38'
    ),
    array('id' => 153,'name' => 'Barshore','district_id' => '39'
    ),
    array('id' => 154,'name' => 'Hurramzai','district_id' => '39'
    ),
    array('id' => 155,'name' => 'Karezat','district_id' => '39'
    ),
    array('id' => 156,'name' => 'Pishin','district_id' => '39'
    ),
    array('id' => 157,'name' => 'Saranan','district_id' => '39'
    ),
    array('id' => 158,'name' => 'Chaman','district_id' => '40'
    ),
    array('id' => 159,'name' => 'Dobandi','district_id' => '40'
    ),
    array('id' => 160,'name' => 'Gulistan','district_id' => '40'
    ),
    array('id' => 161,'name' => 'Killa Abdullah','district_id' => '40'
    ),
    array('id' => 162,'name' => 'Chagai','district_id' => '41'
    ),
    array('id' => 163,'name' => 'Dalbandin','district_id' => '41'
    ),
    array('id' => 164,'name' => 'Nokundi','district_id' => '41'
    ),
    array('id' => 165,'name' => 'Taftan','district_id' => '41'
    ),
    array('id' => 166,'name' => 'Dak','district_id' => '42'
    ),
    array('id' => 167,'name' => 'Nushki','district_id' => '42'
    ),
    array('id' => 168,'name' => 'Ashwat','district_id' => '43'
    ),
    array('id' => 169,'name' => 'Kashatu','district_id' => '43'
    ),
    array('id' => 170,'name' => 'Qamar Din Karez','district_id' => '43'
    ),
    array('id' => 171,'name' => 'Sambaza','district_id' => '43'
    ),
    array('id' => 172,'name' => 'Zhob','district_id' => '43'
    ),
    array('id' => 173,'name' => 'Barkhan','district_id' => '44'
    ),
    array('id' => 174,'name' => 'Drug','district_id' => '45'
    ),
    array('id' => 175,'name' => 'Kingri','district_id' => '45'
    ),
    array('id' => 176,'name' => 'Musakhel','district_id' => '45'
    ),
    array('id' => 177,'name' => 'Badini','district_id' => '46'
    ),
    array('id' => 178,'name' => 'Kanmetharzai','district_id' => '46'
    ),
    array('id' => 179,'name' => 'Killa Saifullah','district_id' => '46'
    ),
    array('id' => 180,'name' => 'Loiband','district_id' => '46'
    ),
    array('id' => 181,'name' => 'Muslim Bagh','district_id' => '46'
    ),
    array('id' => 182,'name' => 'Shinki','district_id' => '46'
    ),
    array('id' => 183,'name' => 'Duki','district_id' => '47'
    ),
    array('id' => 184,'name' => 'Loralai','district_id' => '47'
    ),
    array('id' => 185,'name' => 'Mekhtar','district_id' => '47'
    ),
    array('id' => 186,'name' => 'Sheerani','district_id' => '48'
    ),
    array('id' => 187,'name' => 'Kutmandai','district_id' => '49'
    ),
    array('id' => 188,'name' => 'Sangan','district_id' => '49'
    ),
    array('id' => 189,'name' => 'Sibi','district_id' => '49'
    ),
    array('id' => 190,'name' => 'Bhag','district_id' => '50'
    ),
    array('id' => 191,'name' => 'Lehri','district_id' => '50'
    ),
    array('id' => 192,'name' => 'Harnai','district_id' => '51'
    ),
    array('id' => 193,'name' => 'Khoast','district_id' => '51'
    ),
    array('id' => 194,'name' => 'Sharigh','district_id' => '51'
    ),
    array('id' => 195,'name' => 'Sinjawi','district_id' => '52'
    ),
    array('id' => 196,'name' => 'Ziarat','district_id' => '52'
    ),
    array('id' => 197,'name' => 'Grisini','district_id' => '53'
    ),
    array('id' => 198,'name' => 'Kahan','district_id' => '53'
    ),
    array('id' => 199,'name' => 'Kohlu','district_id' => '53'
    ),
    array('id' => 200,'name' => 'Mawand','district_id' => '53'
    ),
    array('id' => 201,'name' => 'Tamboo','district_id' => '53'
    ),
    array('id' => 202,'name' => 'Baiker','district_id' => '54'
    ),
    array('id' => 203,'name' => 'Dera Bugti','district_id' => '54'
    ),
    array('id' => 204,'name' => 'Loti','district_id' => '54'
    ),
    array('id' => 205,'name' => 'Malam','district_id' => '54'
    ),
    array('id' => 206,'name' => 'Phelawagh','district_id' => '54'
    ),
    array('id' => 207,'name' => 'Pir Koh','district_id' => '54'
    ),
    array('id' => 208,'name' => 'Sangsillah','district_id' => '54'
    ),
    array('id' => 209,'name' => 'Sui','district_id' => '54'
    ),
    array('id' => 210,'name' => 'Baba Kot','district_id' => '55'
    ),
    array('id' => 211,'name' => 'Chattar','district_id' => '55'
    ),
    array('id' => 212,'name' => 'Dera Murad Jamali','district_id' => '55'
    ),
    array('id' => 213,'name' => 'Tamboo','district_id' => '55'
    ),
    array('id' => 214,'name' => 'Gandakha','district_id' => '56'
    ),
    array('id' => 215,'name' => 'Jhat Pat','district_id' => '56'
    ),
    array('id' => 216,'name' => 'Usta Mohammad','district_id' => '56'
    ),
    array('id' => 217,'name' => 'Balanari','district_id' => '57'
    ),
    array('id' => 218,'name' => 'Dhadar','district_id' => '57'
    ),
    array('id' => 219,'name' => 'Khattan','district_id' => '57'
    ),
    array('id' => 220,'name' => 'Mach','district_id' => '57'
    ),
    array('id' => 221,'name' => 'Sanni','district_id' => '57'
    ),
    array('id' => 222,'name' => 'Gandawa','district_id' => '58'
    ),
    array('id' => 223,'name' => 'Jhal Magsi','district_id' => '58'
    ),
    array('id' => 224,'name' => 'Mirpur','district_id' => '58'
    ),
    array('id' => 225,'name' => 'Sohbatpur','district_id' => '59'
    ),
    array('id' => 226,'name' => 'Faridabad','district_id' => '59'
    ),
    array('id' => 227,'name' => 'Sanhri','district_id' => '59'
    ),
    array('id' => 228,'name' => 'Gazg','district_id' => '60'
    ),
    array('id' => 229,'name' => 'Johan','district_id' => '60'
    ),
    array('id' => 230,'name' => 'Kalat','district_id' => '60'
    ),
    array('id' => 231,'name' => 'Mangochar','district_id' => '60'
    ),
    array('id' => 232,'name' => 'Surab','district_id' => '60'
    ),
    array('id' => 233,'name' => 'Dasht','district_id' => '61'
    ),
    array('id' => 234,'name' => 'Khad Koocha','district_id' => '61'
    ),
    array('id' => 235,'name' => 'Kirdgap','district_id' => '61'
    ),
    array('id' => 236,'name' => 'Mastung','district_id' => '61'
    ),
    array('id' => 237,'name' => 'Aranji','district_id' => '62'
    ),
    array('id' => 238,'name' => 'Greshek','district_id' => '62'
    ),
    array('id' => 239,'name' => 'Grasha','district_id' => '62'
    ),
    array('id' => 240,'name' => 'Karakh','district_id' => '62'
    ),
    array('id' => 241,'name' => 'Khuzdar','district_id' => '62'
    ),
    array('id' => 242,'name' => 'Moola','district_id' => '62'
    ),
    array('id' => 243,'name' => 'Nal Tehsil','district_id' => '62'
    ),
    array('id' => 244,'name' => 'Ornach','district_id' => '62'
    ),
    array('id' => 245,'name' => 'Saroona','district_id' => '62'
    ),
    array('id' => 246,'name' => 'Wadh','district_id' => '62'
    ),
    array('id' => 247,'name' => 'Zehri','district_id' => '62'
    ),
    array('id' => 248,'name' => 'Awaran','district_id' => '63'
    ),
    array('id' => 249,'name' => 'Gishkore','district_id' => '63'
    ),
    array('id' => 250,'name' => 'Jhal Jao','district_id' => '63'
    ),
    array('id' => 251,'name' => 'Korak Jahoo','district_id' => '63'
    ),
    array('id' => 252,'name' => 'Mashkai','district_id' => '63'
    ),
    array('id' => 253,'name' => 'Kharan','district_id' => '64'
    ),
    array('id' => 254,'name' => 'Sar-Kharan','district_id' => '64'
    ),
    array('id' => 255,'name' => 'Tohumulk','district_id' => '64'
    ),
    array('id' => 256,'name' => 'Besima','district_id' => '65'
    ),
    array('id' => 257,'name' => 'Mashkhel','district_id' => '65'
    ),
    array('id' => 258,'name' => 'Nag','district_id' => '65'
    ),
    array('id' => 259,'name' => 'Shahgori','district_id' => '65'
    ),
    array('id' => 260,'name' => 'Washuk','district_id' => '65'
    ),
    array('id' => 261,'name' => 'Bela','district_id' => '66'
    ),
    array('id' => 262,'name' => 'Dureji','district_id' => '66'
    ),
    array('id' => 263,'name' => 'Gaddani','district_id' => '66'
    ),
    array('id' => 264,'name' => 'Hub','district_id' => '66'
    ),
    array('id' => 265,'name' => 'Kanraj','district_id' => '66'
    ),
    array('id' => 266,'name' => 'Lakhra','district_id' => '66'
    ),
    array('id' => 267,'name' => 'Liari','district_id' => '66'
    ),
    array('id' => 268,'name' => 'Sonmiani/Winder','district_id' => '66'
    ),
    array('id' => 269,'name' => 'Uthal','district_id' => '66'
    ),
    array('id' => 270,'name' => 'Balnigor','district_id' => '67'
    ),
    array('id' => 271,'name' => 'Buleda','district_id' => '67'
    ),
    array('id' => 272,'name' => 'Dasht','district_id' => '67'
    ),
    array('id' => 273,'name' => 'Hoshab','district_id' => '67'
    ),
    array('id' => 274,'name' => 'Mand','district_id' => '67'
    ),
    array('id' => 275,'name' => 'Tump','district_id' => '67'
    ),
    array('id' => 276,'name' => 'Turbat','district_id' => '67'
    ),
    array('id' => 277,'name' => 'Zamuran','district_id' => '67'
    ),
    array('id' => 278,'name' => 'Gwadar','district_id' => '68'
    ),
    array('id' => 279,'name' => 'Jiwani','district_id' => '68'
    ),
    array('id' => 280,'name' => 'Ormara','district_id' => '68'
    ),
    array('id' => 281,'name' => 'Pasni','district_id' => '68'
    ),
    array('id' => 282,'name' => 'Suntsar','district_id' => '68'
    ),
    array('id' => 283,'name' => 'Gichk','district_id' => '69'
    ),
    array('id' => 284,'name' => 'Gowargo','district_id' => '69'
    ),
    array('id' => 285,'name' => 'Panjgur','district_id' => '69'
    ),
    array('id' => 286,'name' => 'Parome','district_id' => '69'
    ),
    array('id' => 287,'name' => 'Chitral','district_id' => '70'
    ),
    array('id' => 288,'name' => 'Mastuj','district_id' => '70'
    ),
    array('id' => 289,'name' => 'Dir','district_id' => '71'
    ),
    array('id' => 290,'name' => 'Sharingal','district_id' => '71'
    ),
    array('id' => 291,'name' => 'Wari','district_id' => '71'
    ),
    array('id' => 292,'name' => 'Adenzai','district_id' => '72'
    ),
    array('id' => 293,'name' => 'Lal Qila','district_id' => '72'
    ),
    array('id' => 294,'name' => 'Samarbagh(Barwa)','district_id' => '72'
    ),
    array('id' => 295,'name' => 'Temergara','district_id' => '72'
    ),
    array('id' => 296,'name' => 'Babuzai(Swat)','district_id' => '73'
    ),
    array('id' => 297,'name' => 'Barikot','district_id' => '73'
    ),
    array('id' => 298,'name' => 'Behrain','district_id' => '73'
    ),
    array('id' => 299,'name' => 'Charbagh','district_id' => '73'
    ),
    array('id' => 300,'name' => 'Kabal','district_id' => '73'
    ),
    array('id' => 301,'name' => 'Khwaza Khela','district_id' => '73'
    ),
    array('id' => 302,'name' => 'Matta Shamzai','district_id' => '73'
    ),
    array('id' => 303,'name' => 'Alpuri','district_id' => '74'
    ),
    array('id' => 304,'name' => 'Besham','district_id' => '74'
    ),
    array('id' => 305,'name' => 'Puran','district_id' => '74'
    ),
    array('id' => 306,'name' => 'Daggar/Buner','district_id' => '75'
    ),
    array('id' => 307,'name' => 'Gagra','district_id' => '75'
    ),
    array('id' => 308,'name' => 'Khadokhail','district_id' => '75'
    ),
    array('id' => 309,'name' => 'Mandar','district_id' => '75'
    ),
    array('id' => 310,'name' => 'Sam Ranizai','district_id' => '76'
    ),
    array('id' => 311,'name' => 'Swat Ranizai','district_id' => '76'
    ),
    array('id' => 312,'name' => 'Palas','district_id' => '77'
    ),
    array('id' => 313,'name' => 'Pattan','district_id' => '77'
    ),
    array('id' => 314,'name' => 'Dassu','district_id' => '77'
    ),
    array('id' => 315,'name' => 'Kandia','district_id' => '77'
    ),
    array('id' => 316,'name' => 'Balakot','district_id' => '78'
    ),
    array('id' => 317,'name' => 'Mansehra','district_id' => '78'
    ),
    array('id' => 318,'name' => 'Oghi','district_id' => '78'
    ),
    array('id' => 319,'name' => 'Judba','district_id' => '79'
    ),
    array('id' => 320,'name' => 'Khander','district_id' => '79'
    ),
    array('id' => 321,'name' => 'Batagram (Banna)','district_id' => '80'
    ),
    array('id' => 322,'name' => 'Allai','district_id' => '80'
    ),
    array('id' => 323,'name' => 'Abbottabad','district_id' => '81'
    ),
    array('id' => 324,'name' => 'Havelian','district_id' => '81'
    ),
    array('id' => 325,'name' => 'Ghazi','district_id' => '82'
    ),
    array('id' => 326,'name' => 'Haripur','district_id' => '82'
    ),
    array('id' => 327,'name' => 'Katlang','district_id' => '83'
    ),
    array('id' => 328,'name' => 'Mardan','district_id' => '83'
    ),
    array('id' => 329,'name' => 'Takht Bhai','district_id' => '83'
    ),
    array('id' => 330,'name' => 'Lahore','district_id' => '84'
    ),
    array('id' => 331,'name' => 'Razar','district_id' => '84'
    ),
    array('id' => 332,'name' => 'Swabi','district_id' => '84'
    ),
    array('id' => 333,'name' => 'Topi','district_id' => '84'
    ),
    array('id' => 334,'name' => 'Charsadda','district_id' => '85'
    ),
    array('id' => 335,'name' => 'Shabqadar','district_id' => '85'
    ),
    array('id' => 336,'name' => 'Tangi','district_id' => '85'
    ),
    array('id' => 337,'name' => 'Peshawar','district_id' => '86'
    ),
    array('id' => 338,'name' => 'Jahangira','district_id' => '87'
    ),
    array('id' => 339,'name' => 'Nowshera','district_id' => '87'
    ),
    array('id' => 340,'name' => 'Pabbi','district_id' => '87'
    ),
    array('id' => 341,'name' => 'Kohat','district_id' => '88'
    ),
    array('id' => 342,'name' => 'Lachi','district_id' => '88'
    ),
    array('id' => 343,'name' => 'Hangu','district_id' => '89'
    ),
    array('id' => 344,'name' => 'Tall','district_id' => '89'
    ),
    array('id' => 345,'name' => 'Banda Daud Shah','district_id' => '90'
    ),
    array('id' => 346,'name' => 'Karak','district_id' => '90'
    ),
    array('id' => 347,'name' => 'Takht-E-Nasrati','district_id' => '90'
    ),
    array('id' => 348,'name' => 'Bannu','district_id' => '91'
    ),
    array('id' => 349,'name' => 'Domel','district_id' => '91'
    ),
    array('id' => 350,'name' => 'Lakki Marwat','district_id' => '92'
    ),
    array('id' => 351,'name' => 'Naurang','district_id' => '92'
    ),
    array('id' => 352,'name' => 'Dera Ismail Khan','district_id' => '93'
    ),
    array('id' => 353,'name' => 'Daraban','district_id' => '93'
    ),
    array('id' => 354,'name' => 'Paharpur','district_id' => '93'
    ),
    array('id' => 355,'name' => 'Kulachi','district_id' => '93'
    ),
    array('id' => 356,'name' => 'Paroa','district_id' => '93'
    ),
    array('id' => 357,'name' => 'Tank','district_id' => '94'
    ),
    array('id' => 358,'name' => 'Bakrani','district_id' => '95'
    ),
    array('id' => 359,'name' => 'Dokri','district_id' => '95'
    ),
    array('id' => 360,'name' => 'Larkana','district_id' => '95'
    ),
    array('id' => 361,'name' => 'Rato Dero','district_id' => '95'
    ),
    array('id' => 362,'name' => 'Kandhkot','district_id' => '96'
    ),
    array('id' => 363,'name' => 'Kashmore','district_id' => '96'
    ),
    array('id' => 364,'name' => 'Tangwani','district_id' => '96'
    ),
    array('id' => 365,'name' => 'Garhi Yasin','district_id' => '97'
    ),
    array('id' => 366,'name' => 'Khanpur','district_id' => '97'
    ),
    array('id' => 367,'name' => 'Lakhi','district_id' => '97'
    ),
    array('id' => 368,'name' => 'Shikarpur','district_id' => '97'
    ),
    array('id' => 369,'name' => 'Garhi Khairo','district_id' => '98'
    ),
    array('id' => 370,'name' => 'Jacobabad','district_id' => '98'
    ),
    array('id' => 371,'name' => 'Thul','district_id' => '98'
    ),
    array('id' => 372,'name' => 'Kambar','district_id' => '99'
    ),
    array('id' => 373,'name' => 'Kubo Saeed Khan','district_id' => '99'
    ),
    array('id' => 374,'name' => 'Miro Khan','district_id' => '99'
    ),
    array('id' => 375,'name' => 'Nasirabad','district_id' => '99'
    ),
    array('id' => 376,'name' => 'Shahdadkot','district_id' => '99'
    ),
    array('id' => 377,'name' => 'Sujawal Junejo','district_id' => '99'
    ),
    array('id' => 378,'name' => 'Warah','district_id' => '99'
    ),
    array('id' => 379,'name' => 'New Sukkur','district_id' => '100'
    ),
    array('id' => 380,'name' => 'Pano Aqil','district_id' => '100'
    ),
    array('id' => 381,'name' => 'Rohri','district_id' => '100'
    ),
    array('id' => 382,'name' => 'Salehpat','district_id' => '100'
    ),
    array('id' => 383,'name' => 'Sukkur','district_id' => '100'
    ),
    array('id' => 384,'name' => 'Daharki','district_id' => '101'
    ),
    array('id' => 385,'name' => 'Ghotki','district_id' => '101'
    ),
    array('id' => 386,'name' => 'Khangarh (Khanpur)','district_id' => '101'
    ),
    array('id' => 387,'name' => 'Mirpur Mathelo','district_id' => '101'
    ),
    array('id' => 388,'name' => 'Ubauro','district_id' => '101'
    ),
    array('id' => 389,'name' => 'Faiz Ganj','district_id' => '102'
    ),
    array('id' => 390,'name' => 'Gambat','district_id' => '102'
    ),
    array('id' => 391,'name' => 'Khairpur','district_id' => '102'
    ),
    array('id' => 392,'name' => 'Kingri','district_id' => '102'
    ),
    array('id' => 393,'name' => 'Kot Diji','district_id' => '102'
    ),
    array('id' => 394,'name' => 'Mirwah','district_id' => '102'
    ),
    array('id' => 395,'name' => 'Nara','district_id' => '102'
    ),
    array('id' => 396,'name' => 'Sobhodero','district_id' => '102'
    ),
    array('id' => 397,'name' => 'Daur','district_id' => '103'
    ),
    array('id' => 398,'name' => 'Nawab Shah','district_id' => '103'
    ),
    array('id' => 399,'name' => 'Qazi Ahmed','district_id' => '103'
    ),
    array('id' => 400,'name' => 'Sakrand','district_id' => '103'
    ),
    array('id' => 401,'name' => 'Bhiria','district_id' => '104'
    ),
    array('id' => 402,'name' => 'Kandioro','district_id' => '104'
    ),
    array('id' => 403,'name' => 'Mehrabpur','district_id' => '104'
    ),
    array('id' => 404,'name' => 'Moro','district_id' => '104'
    ),
    array('id' => 405,'name' => 'Naushahro Feroze','district_id' => '104'
    ),
    array('id' => 406,'name' => 'Jam Nawaz Ali','district_id' => '105'
    ),
    array('id' => 407,'name' => 'Khipro','district_id' => '105'
    ),
    array('id' => 408,'name' => 'Sanghar','district_id' => '105'
    ),
    array('id' => 409,'name' => 'Shahdadpur','district_id' => '105'
    ),
    array('id' => 410,'name' => 'Sinjhoro','district_id' => '105'
    ),
    array('id' => 411,'name' => 'Tando Adam','district_id' => '105'
    ),
    array('id' => 412,'name' => 'Hyderabad City','district_id' => '106'
    ),
    array('id' => 413,'name' => 'Hyderabad','district_id' => '106'
    ),
    array('id' => 414,'name' => 'Latifabad','district_id' => '106'
    ),
    array('id' => 415,'name' => 'Qasimabad','district_id' => '106'
    ),
    array('id' => 416,'name' => 'Kotri','district_id' => '107'
    ),
    array('id' => 417,'name' => 'Manjhand','district_id' => '107'
    ),
    array('id' => 418,'name' => 'Sehwan','district_id' => '107'
    ),
    array('id' => 419,'name' => 'Thano Bula Khan','district_id' => '107'
    ),
    array('id' => 420,'name' => 'Dadu','district_id' => '108'
    ),
    array('id' => 421,'name' => 'Johi','district_id' => '108'
    ),
    array('id' => 422,'name' => 'Khairpur Nathan Shah','district_id' => '108'
    ),
    array('id' => 423,'name' => 'Mehar','district_id' => '108'
    ),
    array('id' => 424,'name' => 'Hala','district_id' => '109'
    ),
    array('id' => 425,'name' => 'Matiari','district_id' => '109'
    ),
    array('id' => 426,'name' => 'Saeedabad','district_id' => '109'
    ),
    array('id' => 427,'name' => 'Chamber','district_id' => '110'
    ),
    array('id' => 428,'name' => 'Jhando Mari','district_id' => '110'
    ),
    array('id' => 429,'name' => 'Tando Allahyar','district_id' => '110'
    ),
    array('id' => 430,'name' => 'Bulri Shah Karim','district_id' => '111'
    ),
    array('id' => 431,'name' => 'Tando Ghulam Hyder','district_id' => '111'
    ),
    array('id' => 432,'name' => 'Tando Mohammad Khan','district_id' => '111'
    ),
    array('id' => 433,'name' => 'Badin','district_id' => '112'
    ),
    array('id' => 434,'name' => 'Matli','district_id' => '112'
    ),
    array('id' => 435,'name' => 'Shaheed Fazal Rahu','district_id' => '112'
    ),
    array('id' => 436,'name' => 'Talhar','district_id' => '112'
    ),
    array('id' => 437,'name' => 'Tando Bago','district_id' => '112'
    ),
    array('id' => 438,'name' => 'Ghorabari','district_id' => '113'
    ),
    array('id' => 439,'name' => 'Keti Bunder','district_id' => '113'
    ),
    array('id' => 440,'name' => 'Mirpur Sakro','district_id' => '113'
    ),
    array('id' => 441,'name' => 'Thatta','district_id' => '113'
    ),
    array('id' => 442,'name' => 'Jati','district_id' => '114'
    ),
    array('id' => 443,'name' => 'Kharo Chan','district_id' => '114'
    ),
    array('id' => 444,'name' => 'Mirpur Bathoro','district_id' => '114'
    ),
    array('id' => 445,'name' => 'Shah Bunder','district_id' => '114'
    ),
    array('id' => 446,'name' => 'Sujawal','district_id' => '114'
    ),
    array('id' => 447,'name' => 'Digri','district_id' => '115'
    ),
    array('id' => 448,'name' => 'Hussain Bux Marri','district_id' => '115'
    ),
    array('id' => 449,'name' => 'Jhuddo','district_id' => '115'
    ),
    array('id' => 450,'name' => 'Kot Ghulam Mohammad','district_id' => '115'
    ),
    array('id' => 451,'name' => 'Mirpur Khas','district_id' => '115'
    ),
    array('id' => 452,'name' => 'Shujabad','district_id' => '115'
    ),
    array('id' => 453,'name' => 'Sindhri','district_id' => '115'
    ),
    array('id' => 454,'name' => 'Chachro','district_id' => '116'
    ),
    array('id' => 455,'name' => 'Dhali','district_id' => '116'
    ),
    array('id' => 456,'name' => 'Diplo','district_id' => '116'
    ),
    array('id' => 457,'name' => 'Islamkot','district_id' => '116'
    ),
    array('id' => 458,'name' => 'Kaloi','district_id' => '116'
    ),
    array('id' => 459,'name' => 'Mithi','district_id' => '116'
    ),
    array('id' => 460,'name' => 'Nagar Parkar','district_id' => '116'
    ),
    array('id' => 461,'name' => 'Kunri','district_id' => '117'
    ),
    array('id' => 462,'name' => 'Pithoro','district_id' => '117'
    ),
    array('id' => 463,'name' => 'Samaro','district_id' => '117'
    ),
    array('id' => 464,'name' => 'Umerkot','district_id' => '117'
    ),
    array('id' => 465,'name' => 'Ferozabad','district_id' => '118'
    ),
    array('id' => 466,'name' => 'Gulshan-E-Iqbal','district_id' => '118'
    ),
    array('id' => 467,'name' => 'Gulzar-E-Hijri','district_id' => '118'
    ),
    array('id' => 468,'name' => 'Jamshed Quarter','district_id' => '118'
    ),
    array('id' => 469,'name' => 'Mauripur','district_id' => '119'
    ),
    array('id' => 470,'name' => 'Harbour','district_id' => '119'
    ),
    array('id' => 471,'name' => 'Orangi','district_id' => '119'
    ),
    array('id' => 472,'name' => 'Mominabad','district_id' => '119'
    ),
    array('id' => 473,'name' => 'Site','district_id' => '119'
    ),
    array('id' => 474,'name' => 'Baldia','district_id' => '119'
    ),
    array('id' => 475,'name' => 'Manghopir','district_id' => '119'
    ),
    array('id' => 476,'name' => 'Aram Bagh','district_id' => '120'
    ),
    array('id' => 477,'name' => 'Civil Line','district_id' => '120'
    ),
    array('id' => 478,'name' => 'Garden','district_id' => '120'
    ),
    array('id' => 479,'name' => 'Lyari','district_id' => '120'
    ),
    array('id' => 480,'name' => 'Saddar','district_id' => '120'
    ),
    array('id' => 481,'name' => 'Gulberg','district_id' => '121'
    ),
    array('id' => 482,'name' => 'Liaquatabad','district_id' => '121'
    ),
    array('id' => 483,'name' => 'Nazimabad','district_id' => '121'
    ),
    array('id' => 484,'name' => 'New Karachi','district_id' => '121'
    ),
    array('id' => 485,'name' => 'North Nazimabad','district_id' => '121'
    ),
    array('id' => 486,'name' => 'Airport','district_id' => '122'
    ),
    array('id' => 487,'name' => 'Bin Qasim','district_id' => '122'
    ),
    array('id' => 488,'name' => 'Gadab','district_id' => '122'
    ),
    array('id' => 489,'name' => 'Ibrahim Hyderi','district_id' => '122'
    ),
    array('id' => 490,'name' => 'Murad Memon','district_id' => '122'
    ),
    array('id' => 491,'name' => 'Shah Murad','district_id' => '122'
    ),
    array('id' => 492,'name' => 'Korangi','district_id' => '123'
    ),
    array('id' => 493,'name' => 'Landhi','district_id' => '123'
    ),
    array('id' => 494,'name' => 'Madol Colony','district_id' => '123'
    ),
    array('id' => 495,'name' => 'Shah Faisal','district_id' => '123'
    ),
    array('id' => 496,'name' => 'Khara Bajaur','district_id' => '124'
    ),
    array('id' => 497,'name' => 'Utman Khel','district_id' => '124'
    ),
    array('id' => 498,'name' => 'Salarzai','district_id' => '124'
    ),
    array('id' => 499,'name' => 'Nawagai','district_id' => '125'
    ),
    array('id' => 500,'name' => 'Mamund','district_id' => '125'
    ),
    array('id' => 501,'name' => 'Barang','district_id' => '125'
    ),
    array('id' => 502,'name' => 'Bar Chamer Kand','district_id' => '125'
    ),
    array('id' => 503,'name' => 'Yake Ghund','district_id' => '126'
    ),
    array('id' => 504,'name' => 'Ambar Utman Khel','district_id' => '126'
    ),
    array('id' => 505,'name' => 'Pindiali','district_id' => '126'
    ),
    array('id' => 506,'name' => 'Pran Ghar','district_id' => '126'
    ),
    array('id' => 507,'name' => 'Safi','district_id' => '127'
    ),
    array('id' => 508,'name' => 'Upper Mohmand','district_id' => '127'
    ),
    array('id' => 509,'name' => 'Halim Zai','district_id' => '127'
    ),
    array('id' => 510,'name' => 'Jamrud','district_id' => '128'
    ),
    array('id' => 511,'name' => 'Mula Gori','district_id' => '128'
    ),
    array('id' => 512,'name' => 'Landi Kotal','district_id' => '129'
    ),
    array('id' => 513,'name' => 'Bara','district_id' => '130'
    ),
    array('id' => 514,'name' => 'Lower','district_id' => '131'
    ),
    array('id' => 515,'name' => 'Central','district_id' => '131'
    ),
    array('id' => 516,'name' => 'Ismail Zai','district_id' => '132'
    ),
    array('id' => 517,'name' => 'Upper','district_id' => '132'
    ),
    array('id' => 518,'name' => 'Lower Kurram','district_id' => '133'
    ),
    array('id' => 519,'name' => 'Central Kurram F.R.','district_id' => '134'
    ),
    array('id' => 520,'name' => 'Upper Kurram','district_id' => '135'
    ),
    array('id' => 521,'name' => 'Mir Ali','district_id' => '136'
    ),
    array('id' => 522,'name' => 'Spinwam','district_id' => '136'
    ),
    array('id' => 523,'name' => 'Shewa','district_id' => '136'
    ),
    array('id' => 524,'name' => 'Miran Shah','district_id' => '137'
    ),
    array('id' => 525,'name' => 'Datta Khel','district_id' => '137'
    ),
    array('id' => 526,'name' => 'Ghulam Khan','district_id' => '137'
    ),
    array('id' => 527,'name' => 'Razmak','district_id' => '138'
    ),
    array('id' => 528,'name' => 'Dossali','district_id' => '138'
    ),
    array('id' => 529,'name' => 'Gharyum','district_id' => '138'
    ),
    array('id' => 530,'name' => 'Ladha','district_id' => '139'
    ),
    array('id' => 531,'name' => 'Makin','district_id' => '139'
    ),
    array('id' => 532,'name' => 'Sararogha','district_id' => '139'
    ),
    array('id' => 533,'name' => 'Serwekai','district_id' => '140'
    ),
    array('id' => 534,'name' => 'Tiarza','district_id' => '140'
    ),
    array('id' => 535,'name' => 'Wana','district_id' => '141'
    ),
    array('id' => 536,'name' => 'Birmil','district_id' => '141'
    ),
    array('id' => 537,'name' => 'Toi Khullah','district_id' => '141'
    ),
    array('id' => 538,'name' => 'Mazaffarabad','district_id' => '142'
    ),
    array('id' => 539,'name' => 'Patika','district_id' => '142'
    ),
    array('id' => 540,'name' => 'Chikar','district_id' => '143'
    ),
    array('id' => 541,'name' => 'Hattian Bala','district_id' => '143'
    ),
    array('id' => 542,'name' => 'Lipa','district_id' => '143'
    ),
    array('id' => 543,'name' => 'Ath Muqam','district_id' => '144'
    ),
    array('id' => 544,'name' => 'Sharda','district_id' => '144'
    ),
    array('id' => 545,'name' => 'Bagh','district_id' => '145'
    ),
    array('id' => 546,'name' => 'Dheerkot','district_id' => '145'
    ),
    array('id' => 547,'name' => 'Hari Gehal','district_id' => '145'
    ),
    array('id' => 548,'name' => 'Haveli','district_id' => '146'
    ),
    array('id' => 549,'name' => 'Khurshid Abad','district_id' => '146'
    ),
    array('id' => 550,'name' => 'Mumtazabad','district_id' => '146'
    ),
    array('id' => 551,'name' => 'Baloch','district_id' => '147'
    ),
    array('id' => 552,'name' => 'Dolian Jattan','district_id' => '147'
    ),
    array('id' => 553,'name' => 'Mang','district_id' => '147'
    ),
    array('id' => 554,'name' => 'Pallandari','district_id' => '147'
    ),
    array('id' => 555,'name' => 'Tarar Khal','district_id' => '147'
    ),
    array('id' => 556,'name' => 'Abbaspur','district_id' => '148'
    ),
    array('id' => 557,'name' => 'Hajeera','district_id' => '148'
    ),
    array('id' => 558,'name' => 'Rawalakot','district_id' => '148'
    ),
    array('id' => 559,'name' => 'Thorar','district_id' => '148'
    ),
    array('id' => 560,'name' => 'Dudyal','district_id' => '149'
    ),
    array('id' => 561,'name' => 'Mirpur','district_id' => '149'
    ),
    array('id' => 562,'name' => 'Charoi','district_id' => '150'
    ),
    array('id' => 563,'name' => 'Fateh Pur Thakiala','district_id' => '150'
    ),
    array('id' => 564,'name' => 'Khui Rtta','district_id' => '150'
    ),
    array('id' => 565,'name' => 'Kotli','district_id' => '150'
    ),
    array('id' => 566,'name' => 'Sehnsa','district_id' => '150'
    ),
    array('id' => 567,'name' => 'Barnala','district_id' => '151'
    ),
    array('id' => 568,'name' => 'Bhimber','district_id' => '151'
    ),
    array('id' => 569,'name' => 'Samhani','district_id' => '151'
    ),
    array('id' => 570,'name' => 'Gilgit','district_id' => '152'
    ),
    array('id' => 571,'name' => 'Gahkoch','district_id' => '153'
    ),
    array('id' => 572,'name' => 'Gupis','district_id' => '153'
    ),
    array('id' => 573,'name' => 'Ishkoman','district_id' => '153'
    ),
    array('id' => 574,'name' => 'Punial','district_id' => '153'
    ),
    array('id' => 575,'name' => 'Yasin','district_id' => '153'
    ),
    array('id' => 576,'name' => 'Ali Abad','district_id' => '154'
    ),
    array('id' => 577,'name' => 'Gojaal','district_id' => '154'
    ),
    array('id' => 578,'name' => 'Nagar-I','district_id' => '155'
    ),
    array('id' => 579,'name' => 'Nagar-Ii','district_id' => '155'
    ),
    array('id' => 580,'name' => 'Gultari','district_id' => '156'
    ),
    array('id' => 581,'name' => 'Rondu','district_id' => '156'
    ),
    array('id' => 582,'name' => 'Skardu','district_id' => '156'
    ),
    array('id' => 583,'name' => 'Kharmang','district_id' => '157'
    ),
    array('id' => 584,'name' => 'Shigar','district_id' => '158'
    ),
    array('id' => 585,'name' => 'Khaplu','district_id' => '159'
    ),
    array('id' => 586,'name' => 'Mashabrum','district_id' => '159'
    ),
    array('id' => 587,'name' => 'Babu Sar','district_id' => '160'
    ),
    array('id' => 588,'name' => 'Chilas','district_id' => '160'
    ),
    array('id' => 589,'name' => 'Darel','district_id' => '160'
    ),
    array('id' => 590,'name' => 'Tangir','district_id' => '160'
    ),
    array('id' => 591,'name' => 'Astore','district_id' => '161'
    ),
    array('id' => 592,'name' => 'Shounter','district_id' => '161'
    ),


];
foreach ($data as $value) {
    Tehsil::create($value);
}
