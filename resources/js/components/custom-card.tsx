import { Card, CardHeader, CardTitle, CardDescription, CardContent, CardFooter } from "./ui/card"
import { Loader2 } from "lucide-react"

interface CustomCardProps {
    loading?: boolean
    title?: string
    description?: string
    height?: string
    isShowHeader?: boolean
    isShowFooter?: boolean
    children?: React.ReactNode
    footerChildren?: React.ReactNode
}
const CustomCard = ({
    loading,
    title,  
    description,
    height,
    isShowHeader,
    isShowFooter,
    children,
    footerChildren
}: CustomCardProps) => {
  return (
    <div>
      <Card className="relative rounded-[5px] overflow-hidden pt-[20px] gap-4">
        {isShowHeader && (
            <CardHeader className="border-b ">
                <CardTitle className="uppercase">{title}</CardTitle>
                <CardDescription className="pb-[20px]">{description}</CardDescription>
            </CardHeader>
        )}
        <CardContent className={`'px-[10px] ${height ?? 'h-[48]'}`}>
            {children}
        </CardContent>
        {isShowFooter && (
            <CardFooter className="flex justify-center">
                {footerChildren}
            </CardFooter>
        )}

        {loading && (
            <div className="absolute inset-0 flex items-center justify-center bg-white/70 z-10 dark:bg-black/40">
                <Loader2 className="animate-spin size-8 text-muted-foreground"></Loader2>
            </div>
        )}
      </Card>
    </div>
  )
}

export default CustomCard
