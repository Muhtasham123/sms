

const Header = ({text, icon}) => {
  return (
      <header className="bg-[#efebfc] flex items-center gap-4 rounded-b-2xl h-[100px] mb-4 p-4 shadow-[0_6px_10px_-2px_rgba(0,0,0,0.35)] text-gray-500">
        {icon}
        <h1 className="text-left font-bolder text-3xl w-full">{text}</h1>
    </header>
  )
}

export default Header