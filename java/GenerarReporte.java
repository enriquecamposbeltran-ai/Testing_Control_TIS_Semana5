import net.sf.jasperreports.engine.*;

public class GenerarReporte {
    public static void main(String[] args) throws JRException {
        JasperPrint reporte = JasperFillManager.fillReport(
                "polizas.jasper", null,
                new JREmptyDataSource()
        );

        JasperExportManager.exportReportToPdfFile(
                reporte, "ReportePolizas.pdf"
        );

        System.out.println("Reporte generado correctamente.");
    }
}
