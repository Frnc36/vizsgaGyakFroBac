import type { ReceptType } from "../types/ReceptType";

const API_VEGPONT = "http://127.0.0.1:8000/api/receptek";

export function getRecept() {
    return fetch(API_VEGPONT).then((response)=>{
        if (!response.ok) {
            throw new Error("Nem mükszik a feccss! :(");
        }
        return response.json() as Promise<ReceptType[]>
    })
}