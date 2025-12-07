import { useContext } from "react"
import { UserContext } from "../UserContext"
import { toast } from 'react-toastify'
import axios from "axios"

const DeleteModal = ({text, selectedApp, endpoint}) => {
    const {isModalOpen, setIsModalOpen, fetchedItems, setFetchedItems} = useContext(UserContext)

    const handleDelete = async () => {
        try {
            const res = await axios.delete(`http://localhost/student_management_system/${endpoint}?id=${selectedApp.join(",")}`)
            if (res.data.success) {
                setFetchedItems(fetchedItems.filter(app => !selectedApp.includes(app.id)))
            }
            toast.success(res.data.message)
            setIsModalOpen(false)
        } catch (error) {
            console.log(error)
            toast.error("Could not delete application")
            setIsModalOpen(false)
        }
    }

  return (
    <div className = {`h-screen w-screen z-50 bg-gray-500/50 fixed ${isModalOpen ? "flex items-center justify-center" : "hidden"}`}>
        <div className = "w-[50%] h-[30%] bg-white p-4 flex justify-between flex-col">
            <h1 className = "font-bolder text-3xl text-gray-700">{text}</h1>
            <div className = "w-full flex justify-end gap-4" >
                  <button onClick = {handleDelete} className= "p-2 rounded-md text-white bg-black cursor-pointer hover:bg-gray-700">Yes</button>
                <button onClick = {()=>setIsModalOpen(false)} className="p-2 rounded-md text-white bg-black cursor-pointer hover:bg-gray-700">Cancel</button>
            </div>
        </div>
    </div>
  )
}

export default DeleteModal