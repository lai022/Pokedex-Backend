Prerequisites
- PHP >= 8.1
- Composer
- Node.js (v18 or above recommended)
- npm (comes with Node.js)

Install dependencies
- composer install

Generate application key
- php artisan key:generate

Start the development server
- php artisan serve (The API will run at http://127.0.0.1:8000 by default)

API Documentation
Endpoint
- GET http://127.0.0.1:8000/api/pokemons

Query Parameters
- page (int, current page number)
- limit (int, number of records per page)

Sample Request (Send to PokeAPI)
- GET https://pokeapi.co/api/v2/pokemon?limit=1&offset=20

Sample Response (Get from PokeAPI)
[
    {
        "name": "spearow",
        "url": "https://pokeapi.co/api/v2/pokemon/21/"
    }
]

Sample Merged Response (Send to Frontend)
[
    {
        "name": "spearow",
        "image": "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/21.png",
        "types": [
            "normal",
            "flying"
        ],
        "height": 3,
        "weight": 20
    },
]




