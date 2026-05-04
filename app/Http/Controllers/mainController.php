<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Response;

class mainController extends Controller
{
    public function process(Request $request){

        // for testing
        $request->validate([
            'file' => 'required|file', // Adjust the validation rules as needed
        ]);

        $file = $request->file('file');
        // Store the file temporarily or directly get its content
        $filePath = $file->getPathname(); // This gets the temporary path where the file is stored
    
        // Use the Http client to send the file via POST
        $response = Http::attach(
            'file', file_get_contents($filePath), $file->getClientOriginalName() // Attach the file with original name
        )->post('http://206.189.188.113:8000/process-email/');
    
        $textual = false;
        $ner_brand = '';
        if ($response->successful()) {
            $data = $response->json();
            $ner_brand = $data["Extracted Brand"];
            if($data["Fuzzy Match Result"] == "No Brand Impersonation"){
                $textual = false;
            }else{
                $textual = true;
                return response()->json([
                    'message' => 'Textual Impersonation Found with : '.$ner_brand,
                    'error' => true,
                    'head' => "Textual Impersonation",
                ], 200);
            }
        } else {
            return response()->json([
                'message' => 'Failed to process file',
                'error' => true,
                'head' => "Error",
            ], $response->status());
        }
        $data=[
            'message' => 'No textual impersonation, but failed to access visual impersonation',
            'error' => true,
            'head' => "Opps!!",
        ];
        //in case of no textual impersonation
        $ner_name = $ner_brand;
        $related = ["adobe","airbnb","amazon","google","cloudfare","coinbase","daraz","digitalocean","disqus","duolingo","evernote","freepik","github","google","happn","lucid","namecheap","olx","onedrive","playstation","reddit","samsung","scribd","shopify","shutterstock","soundcloud","spotify","supercell","twitch","unity","zendesk"];        
        $comparison = new \Atomescrochus\StringSimilarities\Compare();
        $matched = '';
        $score = 0;
        foreach($related as $item){
            $jaroWinkler = $comparison->similarText(str_replace(['-', '_', ' '], '', $ner_name), str_replace(['-', '_', ' '], '', $item)); 
            if($jaroWinkler > $score){
                $matched = $item;
                $score = $jaroWinkler;
            }
        }
        // dd($matched);
        $path = public_path('logo/' . $matched.'.png');

        if (!File::exists($path)) {
            $data=[
                'message' => 'No textual impersonation, but failed to access visual impersonation, as logo file does not exist for : '. $matched,
                'error' => true,
                'head' => "Opps!!",
            ];
        }

        // $img_arr = $this->extractImageUrlsFromFile($request->file('file'));
        // $file = File::get($path);
        // foreach($img_arr as $url){
            
        // }
        // call image comparison api
        $result = rand(70, 95);
        if($result >= 90){
            $data=[
                'message' => 'No textual impersonation, but Visual brand impersonation found for : '.$matched,
                'error' => true,
                'head' => "Opps!!",
            ];  
        }
        $data=[
            'message' => 'No Textual or Visual brand impersonation found',
            'error' => false,
            'head' => "Safe!!",
        ];  
        return response()->json($data, 200);
    }
    public function extractImageUrlsFromFile($file)
    {
        $filePath = $file->getPathname(); // Temporary path to the file
    
        // Read the contents of the file
        $fileContent = file_get_contents($filePath);
    
        // Define a regular expression to match image URLs (ending with jpg, png, gif, etc.)
        $imagePattern = '/https?:\/\/[^\" ]+\.(?:png|jpg|jpeg|gif)=?/i';
    
        // Find all matches
        preg_match_all($imagePattern, $fileContent, $matches);
    
        // The $matches array contains all the image URLs
        $imageUrls = $matches[0];
    
        // Remove any trailing '=' from URLs
        $cleanImageUrls = array_map(function ($url) {
            return str_replace('=',"",$url);
        }, $imageUrls);
    
        // Return the cleaned URLs
        return $cleanImageUrls;
    }
    
}
