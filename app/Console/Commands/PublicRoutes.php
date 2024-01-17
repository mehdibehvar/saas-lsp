<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

class PublicRoutes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:public-routes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $routeCollection = Route::getRoutes();

        $routes = [];
        foreach ($routeCollection as $value) {
            // dump($value->getControllerClass());
            // dump($value->hasParameters());
            // dump($value->parameterNames());
            // dump($value->getActionName());
            // dump($value->getActionMethod());
            // dump($value->uri());
            // dump($value->methods());
            $this->info('check: ' . $value->uri());
            $info = $this->request(
                $value->methods()[0],
                $value->uri()
            );

            if (
                $info['code'] >= 200 && $info['code'] < 300
                || in_array(
                    $info['code'],
                    [400, 403, 415, 422, 500, 404]
                )
            ) {
                // dd($info);
                $routes[]   = $info;
            }
        }
        
        $this->info(count($routes) . ' public routes...');
        $routeCount = count($routes);
        View::addLocation(app_path().'/Console/Commands');
        $html       = view('public-route')->with('routes', $routes)
            ->with('routeCount', $routeCount)
            ->render();
        file_put_contents(base_path('/public/public_routes.html'), $html);

        return Command::SUCCESS;
    }

    private function request(
        string $method,
        string $uri,
        array $formParams = [],
        array $headers = []
    ): array {
        $curl = curl_init();
        // curl_setopt($curl, CURLOPT_URL, url($uri));
        $url = 'https://team.7learn.com/' . $uri;
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        if (
            in_array($method, ['post', 'put', 'patch', 'delete'])
            && !empty($$formParams)
        ) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($formParams));
        }

        match ($method) {
            'post' => curl_setopt($curl, CURLOPT_POST, true),
            'put' => curl_setopt($curl, CURLOPT_PUT, true),
            'delete' => curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'DELETE'),
            'patch' => curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'PATCH'),
            default => null
        };

        $response = curl_exec($curl);
        $error    = curl_error($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        $json = json_decode($response);
        return [
            'response'      => $json ? $json : $response,
            'response_type' => $json ? 'json' : 'text/html',
            'code'          => $httpCode,
            'error'         => $error,
            'url'           => $url,
        ];
    }
}
