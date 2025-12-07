import {useState, useContext} from "react"
import { UserContext } from "../UserContext"
import axios from "axios"
import { toast } from "react-toastify"
import {ClipLoader} from "react-spinners"


const ChallanModal = ({id}) => {
    const {isChallanModalOpen, setIsChallanModalOpen} = useContext(UserContext)
    const [dateInput, setDateInput] = useState("")
    const [fineInput, setFineInput] = useState("")
    const [isLoading, setIsLoading] = useState(false)

    const generateChallan = async()=>{
        if(!dateInput){
            toast.error("Due date must be entered")
            return
        }
        try {
            setIsLoading(true)
            const res = await axios.post(`http://localhost/student_management_system/challans/generateChallan.php?id=${id.join(",")}`,{type:"admission", due_date:dateInput, fine:fineInput})
            if(res.data.success){
                toast.success("Challans(s) generated and emailed successfully")
            }
            setDateInput("")
            setIsChallanModalOpen(false)
            setIsLoading(false)
        } catch (error) {
            console.log(error.response.data.data)
            toast.error(error.response.data.message)
            setIsLoading(false)
        }
    }
  return (
      <div className={`h-screen w-screen z-50 bg-gray-500/50 fixed ${isChallanModalOpen ? "flex items-center justify-center" : "hidden"}`}>
        {isLoading ?
            <div className="w-[50%] h-[30%] bg-white p-4 flex justify-center items-center">
                  <ClipLoader />
            </div> 
          
          :
          <div className="w-[50%] h-[30%] bg-white p-4 flex justify-between flex-col">
              <input className="p-4 w-full border-1 border-gray-700" type="Date" value={dateInput} onChange={(e) => setDateInput(e.target.value)} placeholder="Enter due date" />

              <input className="p-4 w-full border-1 border-gray-700" type="number" value={fineInput} onChange={(e) => setFineInput(e.target.value)} placeholder="Enter extra fine" />

              <div className="w-full flex justify-end gap-4" >
                  <button onClick={generateChallan} className="p-2 rounded-md text-white bg-black cursor-pointer hover:bg-gray-700">Generate</button>
                  <button onClick={() => setIsChallanModalOpen(false)} className="p-2 rounded-md text-white bg-black cursor-pointer hover:bg-gray-700">Cancel</button>
              </div>
          </div>
        }
      </div>
  )
}

export default ChallanModal