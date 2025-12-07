import {useState, useContext} from "react"
import { UserContext } from '../UserContext'
import axios from "axios"
import { toast } from 'react-toastify'
import { ClipLoader } from "react-spinners"

const RejectModal = ({id}) => {
    const {isRejectModalOpen, setIsRejectModalOpen} = useContext(UserContext)
    const [rejectInput, setRejectInput] = useState("")
    const [isLoading, setIsLoading] = useState(false)

    const handleReject = async()=>{
        if(!rejectInput){
            toast.error("You must enter reason for rejection")
            return
        }
        try{
            setIsLoading(true)
            const res = await axios.put(`http://localhost/student_management_system/applications/updateStatus.php?id=${id}`,{reason:rejectInput, status:"rejected"})

            if (res.data.success) {
                toast.success(res.data.message)
            }
            setRejectInput("")
            setIsRejectModalOpen(false)
            setIsLoading(false)
        }catch(error){
            console.log(error.response.data.message)
            toast.error("Something went wrong")
            setIsRejectModalOpen(false)
            setIsLoading(false)
        }
        
    }
  return (
      <div className={`h-screen w-screen z-50 bg-gray-500/50 fixed ${isRejectModalOpen ? "flex items-center justify-center" : "hidden"}`}>
        {isLoading ?
            <div className="w-[50%] h-[30%] bg-white p-4 flex justify-center items-center">
                <ClipLoader />
            </div>
            :
          <div className="w-[50%] h-[30%] bg-white p-4 flex justify-between flex-col">
              <input className = "p-4 w-full border-1 border-gray-700" type="text" value={rejectInput} onChange={(e)=>setRejectInput(e.target.value)} placeholder="Enter rejection reason"/>
              <div className="w-full flex justify-end gap-4" >
                  <button onClick={handleReject} className="p-2 rounded-md text-white bg-black cursor-pointer hover:bg-gray-700">OK</button>
                  <button onClick={() => setIsRejectModalOpen(false)} className="p-2 rounded-md text-white bg-black cursor-pointer hover:bg-gray-700">Cancel</button>
              </div>
          </div>
        }
      </div>
  )
}

export default RejectModal