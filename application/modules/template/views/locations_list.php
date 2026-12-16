<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/*
| States listed on /our-location.
|
| This one list decides two things:
|   1. which state cards appear on /our-location (views/location.php), and
|   2. which state and city pages go into /sitemap.xml (controllers/Sitemap.php).
|
| To open a state: uncomment its entry here. Its page then lists every city
| that is uncommented in packers_movers/views/data/{slug}.php, and the sitemap
| picks up the state page and all of those cities on the next request.
|
|   slug   the state's URL (/{slug}) and its data file name
|   image  card picture in assets/images/state/
*/
return [
  // [
  //   'name' => 'Delhi',
  //   'image' => 'delhi.jpg',
  //   'slug' => 'delhi',
  // ],
  // [
  //   'name' => 'Madhya Pradesh',
  //   'image' => 'madhya-pradesh.jpg',
  //   'slug' => 'madhya-pradesh',
  // ],
  // [
  //   'name' => 'Haryana',
  //   'image' => 'haryana.jpg',
  //   'slug' => 'haryana',
  // ],
  // [
  //   'name' => 'Telangana',
  //   'image' => 'telangana.jpg',
  //   'slug' => 'telangana',
  // ],
  // [
  //   'name' => 'Uttar Pradesh',
  //   'image' => 'uttar-pradesh.jpg',
  //   'slug' => 'uttar-pradesh',
  // ],
  // [
  //   'name' => 'Nagaland',
  //   'image' => 'nagaland.jpg',
  //   'slug' => 'nagaland',
  // ],
  // [
  //   'name' => 'Jharkhand',
  //   'image' => 'jharkhand.jpg',
  //   'slug' => 'jharkhand',
  // ],
  // [
  //   'name' => 'Maharashtra',
  //   'image' => 'maharashtra.jpg',
  //   'slug' => 'maharashtra',
  // ],
  // [
  //   'name' => 'Kerala',
  //   'image' => 'kerala.jpg',
  //   'slug' => 'kerala',
  // ],
  // [
  //   'name' => 'Tamil Nadu',
  //   'image' => 'tamil-nadu.jpg',
  //   'slug' => 'tamil-nadu',
  // ],
  [
    'name' => 'West Bengal',
    'image' => 'west-bengal.jpg',
    'slug' => 'west-bengal',
  ],
  // [
  //   'name' => 'Karnataka',
  //   'image' => 'karnataka.jpg',
  //   'slug' => 'karnataka',
  // ],
  // [
  //   'name' => 'Odisha',
  //   'image' => 'odisha.jpg',
  //   'slug' => 'odisha',
  // ],
  // [
  //   'name' => 'Rajasthan',
  //   'image' => 'rajasthan.jpg',
  //   'slug' => 'rajasthan',
  // ],
  // [
  //   'name' => 'Gujrat',
  //   'image' => 'gujrat.jpg',
  //   'slug' => 'gujarat',
  // ],
  // [
  //   'name' => 'Chhattisgarh',
  //   'image' => 'chhattisgarh.jpg',
  //   'slug' => 'chhattisgarh',
  // ],
  [
    'name' => 'Bihar',
    'image' => 'bihar.jpg',
    'slug' => 'bihar',
  ],
  // [
  //   'name' => 'Assam',
  //   'image' => 'assam.jpg',
  //   'slug' => 'assam',
  // ],
  // [
  //   'name' => 'Punjab',
  //   'image' => 'punjab.jpg',
  //   'slug' => 'punjab',
  // ],
  // [
  //   'name' => 'Goa',
  //   'image' => 'goa.jpg',
  //   'slug' => 'goa',
  // ],
  // [
  //   'name' => 'Uttarakhand',
  //   'image' => 'uttarakhand.jpg',
  //   'slug' => 'uttarakhand',
  // ],
  // [
  //   'name' => 'Arunachal Pradesh',
  //   'image' => 'arunachal-pradesh.jpg',
  //   'slug' => 'arunachal-pradesh',
  // ],
  // [
  //   'name' => 'Manipur',
  //   'image' => 'manipur.jpg',
  //   'slug' => 'manipur',
  // ],
  // [
  //   'name' => 'Meghalaya',
  //   'image' => 'meghalaya.jpg',
  //   'slug' => 'meghalaya',
  // ],
  // [
  //   'name' => 'Mizoram',
  //   'image' => 'mizoram.jpg',
  //   'slug' => 'mizoram',
  // ],
  // [
  //   'name' => 'Tripura',
  //   'image' => 'tripura.jpg',
  //   'slug' => 'tripura',
  // ],
  // [
  //   'name' => 'Sikkim',
  //   'image' => 'sikkim.jpg',
  //   'slug' => 'sikkim',
  // ],
  // [
  //   'name' => 'Jammu & Kashmir',
  //   'image' => 'jammu-kashmir.jpg',
  //   'slug' => 'jammu-kashmir',
  // ],
  // [
  //   'name' => 'Andhra Pradesh',
  //   'image' => 'andhra-pradesh.jpg',
  //   'slug' => 'andhra-pradesh',
  // ],
  // [
  //   'name' => 'Himachal Pradesh',
  //   'image' => 'himachal-pradesh.jpg',
  //   'slug' => 'himachal-pradesh',
  // ],
];
