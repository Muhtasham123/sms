import { useParams } from "react-router-dom"
import { useState, useEffect, useContext } from "react"
import { FaDownload } from "react-icons/fa6"
import axios from "axios"
import { UserContext } from "../../UserContext"
import RejectModal from "../../components/RejectModal"
import { toast } from "react-toastify"

const OpenedApp = () => {
    const {id} = useParams()
    const [application, setApplication] = useState({})
    const {setIsRejectModalOpen} = useContext(UserContext)

    const fetchApplication = async()=>{
            try {
                const res = await axios.get(`http://localhost/student_management_system/applications/getApplication.php?id=${id}`, { withCredentials: true })
                console.log(res.data.message)
                if(res.data.success){
                    setApplication(res.data.data[0])
                }
            } catch (error) {
                console.log(error)
            }
        }

    const handleDownload = ()=>{
        const url = application.prev_result_card.replace("/upload/", "/upload/fl_attachment/")
        window.open(url,"_blank")
    }

    const handleApprove = async () => {
        try {
            const res = await axios.put(`http://localhost/student_management_system/applications/updateStatus.php?id=${id}`, { status: "approved" })

            if(res.data.success){
                toast.success(res.data.message)
            }
        } catch (error) {
            console.log(error)
            toast.error("Someting went wrong")
        }

    }

    useEffect(()=>{
        fetchApplication()
    },[])

  return (
    <>
    <RejectModal id={id}/>
      <div className="ml-[17vw] w-[calc(100%-17%)] p-4 overflow-x-hidden">
        
          <h1 className="font-bolder text-2xl">Previous result card:</h1>
          <div className="w-full flex flex-col items-center mb-4">
              <div className="w-[30vw] h-[30vh] border-1 border-gray-500 p-4">
                  <img className="w-full h-full object-contain" src={application.prev_result_card} />
              </div>
              <div className="w-[30vw] flex mt-2">
                  <button onClick={handleDownload} className="p-2 cursor-pointer w-full rounded-md bg-green-400 text-white hover:bg-gray-700 flex justify-center items-center gap-4">Download<FaDownload />
                  </button>
              </div>
          </div>

          <table className="w-full">
            <tbody>
                  <tr>
                      <td className="border-1 p-4 font-bolder text-2xl bg-cyan-100">Name:</td>
                      <td className='border-1 p-4'>{application.name}</td>
                  </tr>

                  <tr>
                      <td className="border-1 p-4 font-bolder text-2xl bg-cyan-100">Age:</td>
                      <td className="border-1 p-4">{application.age}</td>
                  </tr>

                  <tr>
                      <td className="border-1 p-4 font-bolder text-2xl bg-cyan-100">CNIC:</td>
                      <td className="border-1 p-4">{application.cnic}</td>
                  </tr>

                  <tr>
                      <td className="border-1 p-4 font-bolder text-2xl bg-cyan-100">Phone no:</td>
                      <td className="border-1 p-4">{application.phno}</td>
                  </tr>

                  <tr>
                      <td className="border-1 p-4 font-bolder text-2xl bg-cyan-100">Email:</td>
                      <td className="border-1 p-4">{application.email}</td>
                  </tr>

                  <tr>
                      <td className="border-1 p-4 font-bolder text-2xl bg-cyan-100">Address:</td>
                      <td className="border-1 p-4">{application.address}</td>
                  </tr>

                  <tr>
                      <td className="border-1 p-4 font-bolder text-2xl bg-cyan-100">Previous Degree:</td>
                      <td className="border-1 p-4">{application.prev_deg}</td>
                  </tr>

                  <tr>
                      <td className="border-1 p-4 font-bolder text-2xl bg-cyan-100">Desired Program:</td>
                      <td className="border-1 p-4">{application.program}</td>
                  </tr>

            </tbody>
        </table>

        <div className = "w-full flex justify-end gap-4 mt-4">
            <button disabled={application.status === "rejected" || application.status === "approved"} onClick={handleApprove} className="p-2 rounded-md bg-green-400 cursor-pointer hover:bg-green-700 disabled:bg-gray-400 disabled:cursor-not-allowed">Approve</button>

            <button disabled={application.status === "rejected" || application.status === "approved"} onClick={() => setIsRejectModalOpen(true)} className={`p-2 rounded-md bg-red-400 cursor-pointer hover:bg-red-700 disabled:bg-gray-400 disabled:cursor-not-allowed`}>Reject</button>
        </div>
    </div>
    </>
  )
}

export default OpenedApp