<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function welcome()
    {
        return view('welcome');
    }

    public function about()
    {
        return view('about');
    }

    public function menu()
    {
        $items = [
            [
                'name' => 'iPhone 15 Pro Max',
                'price' => '$1299',
                'image' => 'https://static1.xdaimages.com/wordpress/wp-content/uploads/2023/09/iphone-15-pro-max-apple-watch-202305750.jpg',
                'description' => 'Titanium finish, A17 chip, and pro camera system for every shoot.',
            ],
            [
                'name' => 'iPhone 15 Pro',
                'price' => '$999',
                'image' => 'https://thfvnext.bing.com/th/id/OIP.HBbuY78PlcRT1X9nq2xZ0AHaHa?w=211&h=180&c=7&r=0&o=7&cb=thfvnextfalcon&dpr=1.3&pid=1.7&rm=3',
                'description' => 'Power and portability in a premium polished design.',
            ],
            [
                'name' => 'iPhone 15',
                'price' => '$799',
                'image' => 'https://thfvnext.bing.com/th/id/OIP.c7Wen3eNh2iKz0KAelo9MgHaEK?w=276&h=180&c=7&r=0&o=7&cb=thfvnextfalcon&dpr=1.3&pid=1.7&rm=3',
                'description' => 'Modern features with long battery life and crisp display.',
            ],
            [
                'name' => 'iPhone 14 Pro',
                'price' => '$899',
                'image' => 'https://thfvnext.bing.com/th/id/OIP.h27knWQSijv658bGkjccSgHaF6?w=205&h=180&c=7&r=0&o=7&cb=thfvnextfalcon&dpr=1.3&pid=1.7&rm=3',
                'description' => 'Advanced photography and smooth performance every day.',
            ],
            [
                'name' => 'iPhone 14',
                'price' => '$699',
                'image' => 'https://thfvnext.bing.com/th/id/OIP.8NJFrEe2zj3poREfe8J83AHaEK?w=248&h=180&c=7&r=0&o=7&cb=thfvnextfalcon&dpr=1.3&pid=1.7&rm=3',
                'description' => 'Dependable speed and reliable camera for everyday use.',
            ],
            [
                'name' => 'iPhone 13',
                'price' => '$599',
                'image' => 'https://b2c-contenthub.com/wp-content/uploads/2021/09/iphone-13.jpg?quality=50&strip=all',
                'description' => 'Compact design with studio-quality photography features.',
            ],
            [
                'name' => 'iPhone SE',
                'price' => '$429',
                'image' => 'https://i1.wp.com/www.digitaltrends.com/wp-content/uploads/2022/08/iPhone-SE-2022-Starlight-Back-in-Hand.jpg',
                'description' => 'Affordable speed and classic feel with modern power.',
            ],
            [
                'name' => 'iPhone 12',
                'price' => '$499',
                'image' => 'https://media.tatacroma.com/Croma%20Assets/Communication/Mobiles/Images/234255_qkyqry.png',
                'description' => 'A timeless display and fast performance for daily use.',
            ],
            [
                'name' => 'iPhone XR',
                'price' => '$349',
                'image' => 'https://thfvnext.bing.com/th/id/OIP.3N_aqK5-SWLE2KTRYXXz8gHaEK?w=307&h=180&c=7&r=0&o=7&cb=thfvnextfalcon&dpr=1.3&pid=1.7&rm=3',
                'description' => 'Great value, bright screen, and solid battery life.',
            ],
        ];

        return view('menu', compact('items'));
    }

    public function contact()
    {
        return view('contact');
    }
}
