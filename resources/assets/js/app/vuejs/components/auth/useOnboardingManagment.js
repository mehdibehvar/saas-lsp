// useAuth.js
import axios from "axios";
import { ref } from "vue";

export const useOnboardingManagment = (apiKey) => {
    const uploadPercent=ref(0);
    const avatarUrl = ref(null);
    const onUploadProgress = (progressEvent) => {
        const {loaded, total} = progressEvent;
        let percent = Math.floor((loaded * 100) / total);
        if (percent <= 100) {
            uploadPercent.value = percent;
        }
    };
    const handleUpload= async (file)=>{
        const formData=new FormData();
        formData.append('file',file);
        formData.append("api_key", apiKey);
        try {
            const uploadUrl = $("link#storage_url").attr("href") + "/process.php";
            const response=await axios.post(uploadUrl,formData,{
                transformRequest: (data, headers) => {
                    if (headers.common != undefined) {
                        delete headers.common["X-Requested-With"];
                    } else {
                        delete headers["X-Requested-With"];
                    }
    
                    return data;
                },
                headers:{
                    'Content-Type':"multipart/form-data",
                },
                onUploadProgress,
            });
            if(response.status){
               avatarUrl.value=response.data.data.data
                uploadPercent.value = 0;
            }else{
                console.log(response);
                toast(response.data.data.message)
                uploadPercent.value = 0;
            }
        } catch (error) {
            console.log(error);
            uploadPercent.value = 0;
        }
    }
    return {
        handleUpload,
        uploadPercent,
        avatarUrl
    };
};
