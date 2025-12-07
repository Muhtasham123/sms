import {useState, useEffect, useRef, useContext} from "react"
import {useParams} from "react-router-dom"
import axios from "axios"
import { UserContext } from "../../UserContext"
import DeleteModal from "../../components/DeleteModal"
import ChallanModal from "../../components/challanModal"
import { MdOutlineDelete } from "react-icons/md";
import DataTable from "../../components/Table"
import {toast} from "react-toastify"
import Header from "../../components/Header"
import { MdOutlinePayment } from "react-icons/md";

import {
    Paper, TextField, InputLabel, Select,
    MenuItem, FormControl, Button
} from '@mui/material';
import SearchIcon from '@mui/icons-material/Search';

import { handleFilter, handleSearch, handleSelect, handleSelectAll } from "../../handelers/handlers"

const Challans = () => {
    const {type} = useParams()
    const [filteredChallans,setFilteredChallans] = useState([])
    const [selectedStatus, setSelectedStatus] = useState("all")
    const [searchChNo, setSearchChNo] = useState("")
    const refs = useRef({})
    const selectRef = useRef([])
    const [selectedChl, setSelectedChl] = useState([])
    const [selectForEnroll, setSelectForEnroll] = useState([])
    const [loading, setLoading] = useState(false)
    const [isSelected, setIsSelected] = useState(false)
    const {fetchedItems, setFetchedItems, setIsModalOpen} = useContext(UserContext)

    const fetchChallans = async()=>{
        try {
            setLoading(true)
            const res = await axios.get(`http://localhost/student_management_system/challans/getChallans.php?type=${type}`, { withCredentials: true })
            console.log(res.data.message)
            if(res.data.success){
                setFetchedItems(res.data.data)
            }
            setLoading(false)
        } catch (error) {
            console.log(error)
            setLoading(false)
        }
    }

    const enroll = async (item) => {
        try {
            setLoading(true)
            const res = await axios.get(`http://localhost/student_management_system/enrollments/enrollStudent.php?id=${selectForEnroll.length === 0 ? [item.app_id] : selectForEnroll}`, { withCredentials: true })
            console.log(res.data.message)
            if (res.data.success) {
                toast.success("Student(s) have been enrolled successfully")
            }
            setLoading(false)
        } catch (error) {
            if(error.response){
                toast.error(error.response.data.message)
            }
            console.log(error)
            setLoading(false)
        }
    }

    useEffect(()=>{
        fetchChallans()
    },[type])

    useEffect(()=>{
        setFilteredChallans(fetchedItems)
    }, [fetchedItems])

    useEffect(() => {
        setSelectedChl([]);
        setSelectForEnroll([]);
        setIsSelected(false)
        Object.values(selectRef.current).forEach((input) => {
            if (input) input.checked = false;
        });
    }, [filteredChallans]);

    if(loading){
        return (
            <></>
        )
    }

  return (
      <>
        <DeleteModal text={"Are you sure you want to delete challans"} selectedApp={selectedChl} endpoint={"/applications/deleteChallans.php"}/>
        <ChallanModal id={selectedChl}/>

          <div className='inline-block ml-[17vw] w-[83vw] h-min-[100vh] p-4 pt-0 overflow-x-hidden'>
            <Header text="Challans" icon={<MdOutlinePayment className="text-3xl" />} />
            <div className="flex flex-col gap-4 w-full h-full justify-center items-center overflow-x-hidden">
                
                <div className = "flex gap-14 items-end">
                    <div className="flex items-center p-2 rounded-md border-1">
                        <input type="checkbox" onChange={() => handleSelectAll(!isSelected, selectRef, setSelectedChl, filteredChallans, setIsSelected, setSelectForEnroll)} className="mr-2 cursor-pointer" />Select All
                    </div>
                    
                    <FormControl variant="standard" sx={{ m: 1, minWidth: 120 }}>
                        <InputLabel id="demo-simple-select-standard-label">Filter by status</InputLabel>
                        <Select
                            labelId="demo-simple-select-standard-label"
                            id="demo-simple-select-standard"
                            value={selectedStatus}
                            onChange={(e)=>handleFilter(e, fetchedItems, setFilteredChallans, setSelectedStatus)}
                            label="Filter by status"
                        >
                            <MenuItem value="all">
                                <em>All</em>
                            </MenuItem>
                            <MenuItem value="pending">Pending</MenuItem>
                            <MenuItem value="paid">Paid</MenuItem>
                        </Select>
                    </FormControl>

                    <div className="flex">
                        <TextField id="standard-basic" label="Enter challan no" variant="standard" value={searchChNo} onChange={(e) => { setSearchChNo(e.target.value) }} />
                        
                        <Button onClick={()=>{handleSearch(searchChNo, setSearchChNo, refs)}} variant="contained" endIcon={<SearchIcon />}>Search
                        </Button>
                    </div>
                </div>
                  {isSelected ?
                      <div className="flex justify-center w-full">
                          <button onClick={() => setIsModalOpen(true)} className="bg-red-900 text-white p-2 cursor-pointer rounded-md ml-2 hover:bg-gray-700">Delete All</button>
                      </div>
                      :
                      null
                  }

               <Paper elevation={4} sx={{minWidth:"70vw"}}>
                    <DataTable
                    filteredItems={filteredChallans}
                    headers={["Select", "Challan No", "Due Date", "Date Created", "Type", "Amount", "Fine", "Status", "Delete", "Enroll"]}
                    desiredCols={["date_created", "challan_no", "status", "amount", "fine", "type", "due_date"]}
                    refs={refs}
                    emptyText="Challans not found"
                    renderRowActions={(item)=>[
                    <button onClick={() => {setIsModalOpen(true)
                                            setSelectedChl([item.id])
                                    }}
                    className='text-red-700 text-xl cursor-pointer  hover:bg-gray-200'>
                    <MdOutlineDelete />
                    </button>,

                    <Button onClick={()=>enroll(item)} variant="outlined">ENROLL</Button>
                    ]}
                    handleSelect={handleSelect}
                    selectedItem={selectedChl}
                    setSelectedItem={setSelectedChl}
                    setIsSelected={setIsSelected}
                    selectRef={selectRef}
                    />
                </Paper>
            </div>
        </div>
      </>
  )
}

export default Challans