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
import { IoDocument } from "react-icons/io5"; 
import {
    Paper, TextField, InputLabel, Select,
    MenuItem, FormControl, Button
} from '@mui/material';
import SearchIcon from '@mui/icons-material/Search';

import { handleFilter, handleSearch, handleSelect, handleSelectAll } from "../../handelers/handlers"

const Enrollments = () => {
    const [filteredEnrollments,setFilteredEnrollments] = useState([])
    const [selectedProg, setSelectedProg] = useState("all")
    const [selectedDept, setSelectedDept] = useState("all")
    const [selectedSec, setSelectedSec] = useState("all")
    const [searchRegNo, setSearchRegNo] = useState("")
    const refs = useRef({})
    const selectRef = useRef([])
    const [selectedEnr, setSelectedEnr] = useState([])
    const [loading, setLoading] = useState(false)
    const [isSelected, setIsSelected] = useState(false)
    const {fetchedItems, setFetchedItems, setIsModalOpen} = useContext(UserContext)
    const [programs, setPrograms] = useState([])
    const [sections, setSections] = useState([])
    const [departments, setDepartments] = useState([])

    const fetchEnrollments = async()=>{
        let url = "http://localhost/student_management_system/enrollments/getEnrollments.php"
        if(selectedProg !== "all"){
            const prog = programs.find((p)=>p.name === selectedProg)
            url = `http://localhost/student_management_system/enrollments/getEnrollments.php?prog_id=${prog.id}`
        }
        else if (selectedDept !== "all") {
            const dept = departments.find((d) => d.name === selectedDept)
            url = `http://localhost/student_management_system/enrollments/getEnrollments.php?dept_id=${dept.id}`
        }
        else if (selectedSec !== "all") {
            const sec = sections.find((s) => s.name === selectedSec)
            url = `http://localhost/student_management_system/enrollments/getEnrollments.php?section_id=${sec.id}`
        }
        try {
            setLoading(true)
            const res = await axios.get(url, { withCredentials: true })
            console.log(res.data.message)

            const prog = await axios.get(`http://localhost/student_management_system/programms/getPrograms.php`, { withCredentials: true })
            console.log(prog.data.message)

            const dept = await axios.get(`http://localhost/student_management_system/departments/getDepartments.php`, { withCredentials: true })
            console.log(dept.data.message)

            const sections = await axios.get(`http://localhost/student_management_system/sections/getSections.php`, { withCredentials: true })
            console.log(sections.data.message)

            if(res.data.success && prog.data.success && dept.data.success && sections.data.success){
                setFetchedItems(res.data.data)
                setPrograms(prog.data.data)
                setDepartments(dept.data.data)
                setSections(sections.data.data)
            }
            setLoading(false)
        } catch (error) {
            console.log(error)
            setLoading(false)
        }
    }

    useEffect(()=>{
        fetchEnrollments()
    },[selectedProg, selectedDept, selectedSec])

    useEffect(()=>{
        setFilteredEnrollments(fetchedItems)
    }, [fetchedItems])

    useEffect(() => {
        setSelectedEnr([]);
        setIsSelected(false)
        Object.values(selectRef.current).forEach((input) => {
            if (input) input.checked = false;
        });
    }, [filteredEnrollments]);

    if(loading){
        return (
            <></>
        )
    }

  return (
      <>
        <DeleteModal text={"Are you sure you want to delete challans"} selectedApp={selectedEnr} endpoint={"/applications/deleteChallans.php"}/>
        <ChallanModal id={selectedEnr}/>

          <div className='inline-block ml-[17vw] w-[83vw] h-min-[100vh] p-4 pt-0 overflow-x-hidden'>
            <Header text="Enrollments" icon={<IoDocument className="text-3xl" />} />
            <div className="flex flex-col gap-4 w-full h-full justify-center items-center overflow-x-hidden">
                
                <div className = "flex gap-4 items-end justify-center w-full">
                    <div className="flex items-center p-2 rounded-md border-1">
                        <input type="checkbox" onChange={() => handleSelectAll(!isSelected, selectRef, setSelectedEnr, filteredEnrollments, setIsSelected)} className="mr-2 cursor-pointer" />Select All
                    </div>
                    
                    <FormControl variant="standard" sx={{ m: 1, minWidth: 120 }}>
                        <InputLabel id="demo-simple-select-standard-label">Filter By Program</InputLabel>
                        <Select
                            labelId="demo-simple-select-standard-label"
                            id="demo-simple-select-standard"
                            value={selectedProg}
                            onChange={(e)=>{
                                setSelectedProg(e.target.value)
                                setSelectedDept("all")
                                setSelectedSec("all")
                            }
                            }
                            label="Filter by status"
                        >
                            <MenuItem value="all">
                                <em>All</em>
                            </MenuItem>
                            {
                                programs.map((p)=>{
                                    return <MenuItem value={p.name}>{p.name}</MenuItem>
                                })
                            }
                        
                        </Select>
                    </FormControl>

                      <FormControl variant="standard" sx={{ m: 1, minWidth: 120 }}>
                          <InputLabel id="demo-simple-select-standard-label">Filter by Section</InputLabel>
                          <Select
                              labelId="demo-simple-select-standard-label"
                              id="demo-simple-select-standard"
                              value={selectedSec}
                              onChange={(e) => {
                                  setSelectedProg("all")
                                  setSelectedDept("all")
                                  setSelectedSec(e.target.value)
                              }
                              }
                              label="Filter by status"
                          >
                              <MenuItem value="all">
                                  <em>All</em>
                              </MenuItem>
                              {
                                  sections.map((s) => {
                                      return <MenuItem value={s.name}>{s.name}</MenuItem>
                                  })
                              }
                          </Select>
                      </FormControl>

                      <FormControl variant="standard" sx={{ m: 1, minWidth: 120 }}>
                          <InputLabel id="demo-simple-select-standard-label">Filter by department</InputLabel>
                          <Select
                              labelId="demo-simple-select-standard-label"
                              id="demo-simple-select-standard"
                              value={selectedDept}
                              onChange={(e) => {
                                  setSelectedProg("all")
                                  setSelectedDept(e.target.value)
                                  setSelectedSec("all")
                              }}
                              label="Filter by status"
                          >
                              <MenuItem value="all">
                                  <em>All</em>
                              </MenuItem>
                              {
                                  departments.map((d) => {
                                      return <MenuItem value={d.name}>{d.name}</MenuItem>
                                  })
                              }
                          </Select>
                      </FormControl>


                    <div className="flex">
                        <TextField id="standard-basic" label="Enter Reg no" variant="standard" value={searchRegNo} onChange={(e) => { setSearchRegNo(e.target.value) }} />
                        
                        <Button onClick={()=>{handleSearch(searchRegNo, setSearchRegNo, refs)}} variant="contained" endIcon={<SearchIcon />}>Search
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
                    filteredItems={filteredEnrollments}
                    headers={["Select", "Reg_no", "Student name", "Semester", "Program", "Section", "Department", "Delete"]}
                    desiredCols={["reg_no", "student_name", "semester", "program_name", "section_name", "department_name"]}
                    refs={refs}
                    emptyText="Enrollments not found"
                    renderRowActions={(item)=>[
                    <button onClick={() => {setIsModalOpen(true)
                                            setSelectedEnr([item.id])
                                    }}
                    className='text-red-700 text-xl cursor-pointer  hover:bg-gray-200'>
                    <MdOutlineDelete />
                    </button>,
                    ]}
                    handleSelect={handleSelect}
                    selectedItem={selectedEnr}
                    setSelectedItem={setSelectedEnr}
                    setIsSelected={setIsSelected}
                    selectRef={selectRef}
                    />
                </Paper>
            </div>
        </div>
      </>
  )
}

export default Enrollments