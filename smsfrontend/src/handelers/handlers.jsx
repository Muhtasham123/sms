import {toast} from "react-toastify"

export const handleFilter = (e, fetchedItems, setFilteredItems, setSelectedStatus) => {
    setSelectedStatus(e.target.value)
    const newItems = fetchedItems.filter((item) => e.target.value !== "all" ? item.status === e.target.value : true)
    setFilteredItems(newItems)
}

export const handleSearch = (searchId, setSearchId, refs) => {

    const targetId = parseInt(searchId)
    const element = refs.current[targetId]
    if (element) {
        element.scrollIntoView({ behavior: "smooth", block: "center" })
        element.focus()
        setSearchId("")
    }
    else {
        toast.error("Application not found")
        setSearchId("")
    }
}

export const handleSelect = (e, appId, selectedApp, setSelectedApp, setIsSelected)=>{
    if (e.target.checked) {
        setSelectedApp([...selectedApp, appId])
        setIsSelected(true)
    }
    else { 
        setSelectedApp((prev)=>{
            const newSelectedApp = prev.filter(id => id !== appId)
            if(newSelectedApp.length === 0){
                setIsSelected(false)
            }
            return newSelectedApp
        })
    }
        
}

export const handleSelectAll = (flag, selectRef,setSelectedItem, filteredItems, setIsSelected, setSelectForEnroll)=>{
        setIsSelected(flag);
        Object.values(selectRef.current).forEach((input) => {
            if (input) input.checked = flag;
        });

        if (flag) {
            setSelectedItem(filteredItems.map((a) => a.id));
            if(setSelectForEnroll){
                setSelectForEnroll(filteredItems.map((a) => a.app_id));
            }
        } else {
            setSelectedItem([]);
        }
}