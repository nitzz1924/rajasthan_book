<?php

namespace App\Console\Commands;

use App\Models\Game;
use App\Models\predictresult;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Insertpredictdata extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'data:insertpredictdata';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
    
        $currentTime = now()->format('H:i'); // "HH:MM" format

        // Your target/given time
        $targetTime = "17:13"; // 5:30 AM
        $games =  Game::where('status' , 'Active')->get();
        
        // Compare
        foreach($games as  $game){
               if ($currentTime >= $game->time) {
                echo $game->time;
            // Convert panna array to a string for database/API
            $panna = $this->generateDailyArray();

            // Calculate pair and single based on the same number
            $pair = $this->sumOfDigitsUser($panna);
            $single = $pair % 10;
            $data = [
                'panna' => $panna,   // string of numbers
                'pair' => $pair,     // integer
                'single' => $single, // integer
                'gameid' => $game->id
            ];

            // Call your Laravel API endpoint (replace URL accordingly)
            $response = Http::post('http://127.0.0.1:8000/api/gamehistory', $data);

            // Check API response
            if ($response->successful()) {
                Log::info('API call successful: ' . json_encode($response->json()));
            } else {
                Log::error('API call failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'data_sent' => $data,
                ]);
            }
            echo "It's time! Execute your logic.";
        } else {
             Log::error('not metch time current Time : '.$currentTime.' - game time :'.$game->time);
        }
        }

    }
    function sumOfDigitsUser($num)
    {
        return array_sum(str_split((string) abs((int) $num)));
    }
    function generateDailyArray()
    {


        // create a random base number (100–999)
        $val = rand(100, 999);

        // split digits and apply your sorting logic
        $valArr = str_split((string) $val);

        $mapped = array_map(fn($d) => $d === '0' ? '10' : $d, $valArr);
        sort($mapped, SORT_NUMERIC);
        $mapped = array_map(fn($d) => $d === '10' ? '0' : $d, $mapped);

        $arr = implode('', $mapped);


        return $arr;
    }
}
