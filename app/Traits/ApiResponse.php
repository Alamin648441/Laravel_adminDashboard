<?php

namespace App\Traits;

trait ApiResponse
{
    public function success($data, $message = null, $code=200, $pagination= false){
        $response = [
            'success' => true,
            'message'=> $message,
            'data' => $data,
            'code'=> $code,
        ];    
        
        if($pagination){
            $meta =[
                'current_page' => $data->currentPage(),
                'last_page'=> $data->lastPage(),
                'per_page'=> $data->perPage(),
                'total'=> $data->total(),
                'prev_page_url' =>$data->prev_page_url(),
                'next_page'=> $data->next_page_url(),

            ];
            $response['meta'] = $meta;

            return response()->json($response , $code);
        }
        
    }

    public function error($data, $message = null, $code= 400, ){
        return response()->json( [
            'success' => false,
            'error'=> $message,
            'data'=> $data,
            'code'=> $code
            ],$code);

    }



}