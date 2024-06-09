import { route } from 'ziggy-js';


export const uploadApi=(apiName,parameters)=>{
    return route(apiName,parameters)
}
