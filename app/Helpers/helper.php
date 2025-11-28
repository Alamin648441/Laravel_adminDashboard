<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

function uploadedFile(UploadedFile $file, string $folderName , ?string $customName = false){
    try{
    $folderPath = public_path($folderName);

    if(! File::exists($folderPath)){
        File::makeDirectory($folderPath,0755, true);
    }

    $fileName = $customName 
    ? $folderName .".". $file->getClientOriginalExtension()
    : time().'.'.$file->getClientOriginalName();
    $file->move($folderPath, $fileName);
    return '/'. trim($folderName,'/').'/'. $fileName;
}
catch(\Exception $e){
    return $e;
}

}



function deleteFile(?string $filePath , bool $isPublic = true) bool{
    if(!$isPublic)
    {
        return false;
    }

    try{
        $fullPath = $isPublic ? public_path($fullPath) :  storage_path($filePath);
        if(File::exists($fullPath)){
            File::delete($fullPath);
            Log::info("File deleted : {$fullPath}");
            return true;
        }
    }
    catch(\Exception $e){
        Log::error("File deletion Failed :{$filePath}-". $e_>getMessage());
    }

    return false;

    

}