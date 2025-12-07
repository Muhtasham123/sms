import {
    Table, TableBody, TableCell, TableContainer,
    TableHead, TableRow
} from '@mui/material';
import CheckCircleIcon from '@mui/icons-material/CheckCircle';
import CancelIcon from '@mui/icons-material/Cancel';
import AdjustIcon from '@mui/icons-material/Adjust';


const DataTable = ({filteredItems, headers, desiredCols, refs, emptyText, renderRowActions, handleSelect, selectedItem, setSelectedItem, setIsSelected, selectRef}) => {
  return (
      <TableContainer>
          <Table>
              <TableHead>
                  <TableRow>
                    {
                        headers.map((header, index) => <TableCell key={index}>{header}</TableCell>)
                    }
                  </TableRow>
              </TableHead>
              <TableBody>
                  {
                      filteredItems.length === 0 ?
                          <TableRow>
                              <TableCell colSpan={headers.length} align="center">{emptyText}</TableCell>
                          </TableRow>
                          :
                          filteredItems.map((item) => {
                            const entries = Object.entries(item)
                            const desiredEntries = entries.filter(([key, value])=>{
                                return desiredCols.includes(key)
                            })
                              return <TableRow key={item.id} ref={(el) => { refs.current[item.id] = el }} tabIndex={-1} className="focus:bg-blue-300">
                                  <TableCell>
                                      <input className="cursor-pointer" type="checkbox" onChange={(e) => handleSelect(e, item.id, selectedItem, setSelectedItem, setIsSelected)} ref={(el) => { if (el) selectRef.current[item.id] = el }} />
                                  </TableCell>
                                  {
                                      desiredEntries.map(([key, value], index) => {
                                        if(key === "status"){
                                            return <TableCell key={index}>{value === "approved" || value === "paid" ? <CheckCircleIcon color="success" /> : value === "pending" ? <AdjustIcon sx={{ color: 'goldenrod' }} /> : <CancelIcon color="error" />}{value}</TableCell>
                                        }
                                        return <TableCell key={index}>{value}</TableCell>
                                      })
                                    
                                  }
                                  {
                                    renderRowActions(item).map((item, index)=><TableCell key={index}>{item}</TableCell>)
                                  }
                                     
                              </TableRow>
                          })
                  }
              </TableBody>
          </Table>
      </TableContainer>
  )
}

export default DataTable