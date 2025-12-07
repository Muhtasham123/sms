import {useState, useEffect, useRef, useContext} from "react"
import axios from "axios"
import { UserContext } from "../../UserContext"
import DeleteModal from "../../components/DeleteModal"
import ChallanModal from "../../components/challanModal"
import DataTable from "../../components/Table"
import { Link } from "react-router-dom"
import { IoMdOpen } from "react-icons/io";
import { MdOutlineDelete } from "react-icons/md";
import Header from "../../components/Header"
import {
    Paper, TextField, InputLabel, Select,
    MenuItem, FormControl, Button
} from '@mui/material';
import SearchIcon from '@mui/icons-material/Search';

import { handleFilter, handleSearch, handleSelect, handleSelectAll } from "../../handelers/handlers"
import { IoDocument } from "react-icons/io5";

const Applications = () => {
    const [filteredApplications,setFilteredApplications] = useState([])
    const [selectedStatus, setSelectedStatus] = useState("all")
    const [searchId, setSearchId] = useState("")
    const refs = useRef({})
    const selectRef = useRef([])
    const [selectedApp, setSelectedApp] = useState([])
    const [loading, setLoading] = useState(false)
    const [isSelected, setIsSelected] = useState(false)
    const {setIsModalOpen, setIsChallanModalOpen, fetchedItems, setFetchedItems} = useContext(UserContext)

    const fetchApplications = async()=>{
        try {
            setLoading(true)
            const res = await axios.get("http://localhost/student_management_system/applications/getApplication.php",{withCredentials:true})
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

    useEffect(()=>{
        fetchApplications()
    },[])

    useEffect(()=>{
        setFilteredApplications(fetchedItems)
    }, [fetchedItems])

    useEffect(() => {
        setSelectedApp([]);
        setIsSelected(false)
        Object.values(selectRef.current).forEach((input) => {
            if (input) input.checked = false;
        });
    }, [filteredApplications]);

    if(loading){
        return (
            <></>
        )
    }

  return (
      <>
        <DeleteModal text={"Are you sure you want to delete applications"} selectedApp={selectedApp} endpoint={"/applications/deleteApplications.php"}/>
        <ChallanModal id={selectedApp}/>

          <div className='bg-[#fafafa] inline-block ml-[17vw] w-[83vw] h-min-[100vh] p-4 pt-0  overflow-x-hidden'>
              <Header text="Admission Applications" icon={<IoDocument className="text-3xl" />} />
            <div className="flex flex-col gap-4 w-full h-full justify-center items-center overflow-x-hidden">
                
                <div className = "flex gap-14 items-end">
                    <div className="flex items-center p-2 rounded-md border-1">
                        <input type="checkbox" onChange={() => handleSelectAll(!isSelected, selectRef, setSelectedApp, filteredApplications, setIsSelected)} className="mr-2 cursor-pointer" />Select All
                    </div>
                    
                    
                        <FormControl variant="standard" sx={{ m: 1, minWidth: 120 }}>
                          <InputLabel id="demo-simple-select-standard-label">Filter by status</InputLabel>
                          <Select
                              labelId="demo-simple-select-standard-label"
                              id="demo-simple-select-standard"
                              value={selectedStatus}
                              onChange={(e)=>handleFilter(e, fetchedItems, setFilteredApplications, setSelectedStatus)}
                              label="Filter by status"
                          >
                              <MenuItem value="all">
                                  <em>All</em>
                              </MenuItem>
                              <MenuItem value="pending">Pending</MenuItem>
                              <MenuItem value="approved">Approved</MenuItem>
                              <MenuItem value="rejected">Rejected</MenuItem>
                          </Select>
                        </FormControl>

                    <div className="flex">
                          <TextField id="standard-basic" label="Enter application id" variant="standard" value={searchId} onChange={(e) => { setSearchId(e.target.value) }} />

                          <Button onClick={()=>{handleSearch(searchId, setSearchId, refs)}} variant="contained" endIcon={<SearchIcon />}>
                              Search
                          </Button>
                    </div>
                </div>
                  {isSelected ?
                      <div className="flex justify-center w-full">
                          <button onClick={() => setIsModalOpen(true)} className="bg-red-900 text-white p-2 cursor-pointer rounded-md ml-2 hover:bg-gray-700">Delete All</button>
                          <button onClick={() => setIsChallanModalOpen(true)} className="bg-green-900 text-white p-2 cursor-pointer rounded-md ml-2 hover:bg-gray-700">{"Generate Challan(s)"}</button>
                      </div>
                      :
                      null
                  }
            <Paper elevation={4} sx={{minWidth:"70vw"}}>
                  <DataTable
                    filteredItems={filteredApplications}
                    headers={["Select", "ID", "Status", "Submission_date", "Open", "Delete"]}
                    desiredCols={["id", "date_created", "status"]}
                    refs={refs}
                    emptyText="Applications not found"
                    renderRowActions={(item)=>[
                        <Link to={`/admin/application/${item.id}`} className='text-blue-700 text-xl hover:bg-gray-400'><IoMdOpen />
                        </Link>,

                        <button onClick={() => {setIsModalOpen(true)
                                                setSelectedApp([item.id])
                                        }}
                        className='text-red-700 text-xl cursor-pointer  hover:bg-gray-200'>
                        <MdOutlineDelete />
                        </button>
                    ]}
                    handleSelect={handleSelect}
                    selectedItem={selectedApp}
                    setSelectedItem={setSelectedApp}
                    setIsSelected={setIsSelected}
                    selectRef={selectRef}
                  />
            </Paper>
            </div>
        </div>
      </>
  )
}

export default Applications